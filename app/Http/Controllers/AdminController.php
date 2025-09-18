<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use App\Models\Shift; // <-- WAJIB: Import model Shift
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Logika dashboard Anda tetap sama, tidak perlu diubah.
        $appTimezone = config('app.timezone');
        $now = Carbon::now($appTimezone);
        $today = $now->toDateString();
        $startOfMonth = $now->copy()->startOfMonth()->toDateString();
        $endOfMonth = $now->copy()->endOfMonth()->toDateString();

        $totalKaryawan = User::where('role', User::ROLE_EMPLOYEE)->count();

        $attendancesToday = Attendance::with('user')
                                ->where('date', $today)
                                ->get();
        $tepatWaktuHariIni = $attendancesToday->filter(function ($attendance) {
            return $attendance->status === 'hadir' && $attendance->keterangan !== 'Terlambat';
        })->count();
        $terlambatHariIni = $attendancesToday->where('status', 'hadir')
                                          ->where('keterangan', 'Terlambat')
                                          ->count();
        $hadirHariIni = $attendancesToday->where('status', 'hadir')->count();

        $attendancesThisMonth = Attendance::whereBetween('date', [$startOfMonth, $endOfMonth])
                                    ->get();
        $totalHadirBulanIni = $attendancesThisMonth->where('status', 'hadir')->count();
        $totalTepatWaktuBulanIni = $attendancesThisMonth->filter(function ($attendance) {
            return $attendance->status === 'hadir' && $attendance->keterangan !== 'Terlambat';
        })->count();
        $persentaseTepatWaktu = ($totalHadirBulanIni > 0) ? round(($totalTepatWaktuBulanIni / $totalHadirBulanIni) * 100, 2) : 0;
        $tidakMasukDenganKeteranganBulanIni = $attendancesThisMonth->whereIn('status', ['izin', 'sakit'])->count();

        return view('admin.dashboardAdmin', compact(
            'totalKaryawan', 'persentaseTepatWaktu', 'tepatWaktuHariIni', 'terlambatHariIni', 'hadirHariIni', 'tidakMasukDenganKeteranganBulanIni'
        ));
    }

    public function karyawan(Request $request)
    {
        // --- PERUBAHAN ---
        // Mengambil data shift untuk digunakan di form "Tambah Pengguna" yang ada di dalam view dataKaryawan.
        $shiftsByLocation = Shift::with('location')->get()->groupBy('location.name');

        $searchQuery = $request->input('search_pengguna');
        // Eager load relasi 'shifts.location' untuk menampilkan nama shift dan lokasi di tabel
        $query = User::with('shifts.location');

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('name', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('nik', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('email', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('jabatan', 'LIKE', "%{$searchQuery}%");
            });
        }

        $users = $query->orderBy('created_at', 'asc')->paginate(10)->withQueryString();

        // Mengirim data shiftsByLocation ke view
        return view('admin.dataKaryawan', compact('users', 'shiftsByLocation'));
    }

    public function storeKaryawan(Request $request)
    {
        // Validasi input, hapus jadwal_kerja_*, tambahkan validasi untuk shifts
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16', 'unique:users,nik'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_EMPLOYEE])],
            'shifts' => ['nullable', 'array'], // Memastikan 'shifts' adalah array jika ada
            'shifts.*' => ['exists:shifts,id'], // Memastikan setiap ID shift ada di database
        ]);

        // Buat pengguna baru, hapus jadwal_kerja_* dari data create
        $user = User::create([
            'name' => $validatedData['name'],
            'nik' => $validatedData['nik'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'jabatan' => $validatedData['jabatan'],
            'role' => $validatedData['role'],
        ]);

        // Menugaskan shift ke pengguna baru menggunakan relasi Many-to-Many
        if ($request->has('shifts')) {
            $user->shifts()->attach($request->input('shifts'));
        }

        return redirect()->route('admin.karyawan')->with('success', 'Pengguna baru berhasil dibuat.');
    }

    public function editKaryawan(User $user)
    {
        // Mengambil semua shift, dikelompokkan berdasarkan lokasi untuk ditampilkan di form
        $shiftsByLocation = Shift::with('location')->orderBy('start_time')->get()->groupBy('location.name');

        // Mengambil ID dari shift yang sudah dimiliki user ini untuk menandai checkbox
        $userShiftIds = $user->shifts->pluck('id')->toArray();

        // Mengambil daftar role (jika masih diperlukan)
        $roles = [User::ROLE_ADMIN, User::ROLE_EMPLOYEE];

        return view('admin.karyawan.edit', compact('user', 'roles', 'shiftsByLocation', 'userShiftIds'));
    }

    public function updateKaryawan(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_EMPLOYEE])],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'shifts' => ['nullable', 'array'],
            'shifts.*' => ['exists:shifts,id'],
        ]);

        // Update data utama pengguna
        $user->update([
            'name' => $validatedData['name'],
            'nik' => $validatedData['nik'],
            'email' => $validatedData['email'],
            'jabatan' => $validatedData['jabatan'],
            'role' => $validatedData['role'],
        ]);

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($validatedData['password']);
            $user->save();
        }

        // Sinkronisasi shift.
        // Method sync() akan otomatis menangani penambahan, penghapusan, dan pemeliharaan relasi di tabel pivot.
        $user->shifts()->sync($request->input('shifts', []));

        return redirect()->route('admin.karyawan')->with('success', 'Data pengguna dan penugasan shift berhasil diperbarui.');
    }

    public function destroyKaryawan(User $user)
    {
        // Logika destroy tetap sama
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.karyawan')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return redirect()->route('admin.karyawan')->with('success', 'Data pengguna berhasil dihapus.');
    }

    public function rekapAbsensi(Request $request)
{
    $appTimezone = config('app.timezone');
    $now = Carbon::now($appTimezone);

    $selectedYear = $request->input('year', $now->year);
    $selectedMonth = $request->input('month', $now->month);
    $search = $request->input('search'); // Ambil input pencarian

    try {
        $currentFilterDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1, $appTimezone);
    } catch (\Exception $e) {
        $currentFilterDate = $now->copy();
        $selectedYear = $now->year;
        $selectedMonth = $now->month;
    }

    $startOfSelectedMonth = $currentFilterDate->copy()->startOfMonth();
    $endOfSelectedMonth = $currentFilterDate->copy()->endOfMonth();

    $query = Attendance::with('user')
        ->whereBetween('date', [$startOfSelectedMonth->toDateString(), $endOfSelectedMonth->toDateString()]);

    // Filter berdasarkan nama atau NIK jika ada input pencarian
    if ($search) {
        $query->whereHas('user', function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('nik', 'like', '%' . $search . '%');
        });
    }

    $rekapAttendances = $query->orderBy('date', 'desc')
        ->orderBy('user_id', 'asc')
        ->orderBy('check_in', 'asc')
        ->paginate(20)
        ->withQueryString();

    $yearsForFilter = [];
    $currentYear = $now->year;
    for ($year = $currentYear + 1; $year >= $currentYear - 5; $year--) {
        $yearsForFilter[] = $year;
    }

    $monthsForFilter = [];
    for ($month = 1; $month <= 12; $month++) {
        $monthsForFilter[$month] = Carbon::create()->month($month)->locale('id')->getTranslatedMonthName();
    }

    if (Attendance::count() == 0 && !$request->has('month') && !$request->has('year')) {
        $yearsForFilter = [$now->year];
        $monthsForFilter = [$now->month => Carbon::create()->month($now->month)->locale('id')->getTranslatedMonthName()];
    }

    return view('admin.rekapAbsensi', compact(
        'rekapAttendances', 'yearsForFilter', 'monthsForFilter',
        'selectedYear', 'selectedMonth', 'search'
    ));
}


    public function profilAdmin()
    {
        return view('admin.profilAdmin');
    }
}
