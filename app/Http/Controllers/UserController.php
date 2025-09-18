<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Menampilkan halaman home untuk user.
     */
    public function home(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        $now = Carbon::now(config('app.timezone'));

        $selectedYear = $request->input('year', $now->year);
        $selectedMonth = $request->input('month', $now->month);

        // Panggil helper method untuk mendapatkan rekap absensi
        $attendanceSummary = $this->_getAttendanceSummary($user, $selectedYear, $selectedMonth);

        // Logika untuk data filter dropdown (tidak berubah)
        $filterData = $this->_getFilterData();

        return view('user.home', array_merge(
            $attendanceSummary,
            $filterData,
            [
                'selectedYear' => $selectedYear,
                'selectedMonth' => $selectedMonth,
            ]
        ));
    }

    /**
     * Menampilkan halaman profil user.
     */
    public function profil(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        $now = Carbon::now(config('app.timezone'));

        $selectedYear = $request->input('year', $now->year);
        $selectedMonth = $request->input('month', $now->month);

        // Panggil helper method yang sama untuk mendapatkan rekap absensi
        $attendanceSummary = $this->_getAttendanceSummary($user, $selectedYear, $selectedMonth);

        // Logika untuk data filter dropdown (tidak berubah)
        $filterData = $this->_getFilterData();

        return view('user.profil', array_merge(
            $attendanceSummary,
            $filterData,
            [
                'selectedYear' => $selectedYear,
                'selectedMonth' => $selectedMonth,
            ]
        ));
    }

    /**
     * Private helper method untuk menghitung rekapitulasi absensi.
     * Logika utama diperbaiki di sini.
     */
    private function _getAttendanceSummary(User $user, int $year, int $month): array
    {
        $now = Carbon::now(config('app.timezone'));
        try {
            $currentFilterDate = Carbon::createFromDate($year, $month, 1, config('app.timezone'));
        } catch (\Exception $e) {
            $currentFilterDate = $now->copy();
        }

        $startOfMonth = $currentFilterDate->copy()->startOfMonth();
        $endOfMonth = $currentFilterDate->copy()->endOfMonth();

        // Ambil semua data absensi user pada bulan yang dipilih
        $attendancesThisMonth = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->get();

        // ========= PERUBAHAN LOGIKA UTAMA ADA DI SINI =========

        // 1. Hitung Hadir & Terlambat
        $rekapHadir = $attendancesThisMonth->where('status', 'hadir')->count();
        $rekapTerlambat = $attendancesThisMonth->where('status', 'hadir')
                                             ->where('keterangan', 'Terlambat')
                                             ->count();

        // 2. Hitung Sakit (HANYA YANG DISETUJUI)
        $rekapSakit = $attendancesThisMonth->where('status', 'sakit')
                                           ->where('approval_status', 'approved')
                                           ->count();

        // 3. Hitung Izin (HANYA YANG DISETUJUI)
        $rekapIzin = $attendancesThisMonth->where('status', 'izin')
                                          ->where('approval_status', 'approved')
                                          ->count();

        // 4. Hitung Alpha (TERMASUK YANG DITOLAK)
        // Logika perhitungan alpha lama sudah benar karena status yang ditolak diubah menjadi 'alpha'
        // Namun, kita sederhanakan perhitungannya
        $rekapAlpha = $attendancesThisMonth->where('status', 'alpha')->count();

        // Logika untuk mengecek hari kerja tanpa absensi (opsional, jika Anda masih ingin menggunakannya)
        // Jika Anda hanya ingin menghitung status 'alpha' dari data yang ada, Anda bisa menghapus blok ini
        $endDateForAlphaCheck = $currentFilterDate->isSameMonth($now, true) ? $now->copy()->min($endOfMonth) : $endOfMonth->copy();
        if ($user->jadwal_kerja_mulai && $user->jadwal_kerja_selesai) {
            $period = CarbonPeriod::create($startOfMonth, $endDateForAlphaCheck);
            foreach ($period as $date) {
                if ($date->isWeekday()) { // Cek jika hari kerja
                    // Cek jika ada record absensi APAPUN (termasuk pending) untuk hari itu
                    $hasAnyRecord = $attendancesThisMonth->contains(function ($attendance) use ($date) {
                        return Carbon::parse($attendance->date)->isSameDay($date);
                    });
                    // Jika sama sekali tidak ada record untuk hari kerja, maka hitung alpha
                    if (!$hasAnyRecord) {
                        $rekapAlpha++;
                    }
                }
            }
        }

        // ========= AKHIR PERUBAHAN LOGIKA =========

        // Ambil waktu login hari ini
        $loginTime = null;
        $attendanceToday = $attendancesThisMonth->firstWhere('date', $now->toDateString());
        if ($attendanceToday && $attendanceToday->check_in) {
            $loginTime = Carbon::parse($attendanceToday->check_in)->format('H:i');
        }

        return compact(
            'loginTime',
            'rekapHadir',
            'rekapSakit',
            'rekapIzin',
            'rekapAlpha',
            'rekapTerlambat'
        );
    }

    /**
     * Private helper method untuk mendapatkan data filter bulan dan tahun.
     */
    private function _getFilterData(): array
    {
        $now = Carbon::now(config('app.timezone'));
        $yearsForFilter = [];
        for ($year = $now->year + 1; $year >= $now->year - 5; $year--) {
            $yearsForFilter[] = $year;
        }

        $monthsForFilter = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthsForFilter[$month] = Carbon::create()->month($month)->locale('id')->getTranslatedMonthName();
        }

        return compact('yearsForFilter', 'monthsForFilter');
    }

    // ... Method history(), showAbsenPage(), login(), showMapDetail()
    public function history(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        $now = Carbon::now(config('app.timezone'));
        $selectedYear = $request->input('year', $now->year);
        $selectedMonth = $request->input('month', $now->month);

        try {
            $currentFilterDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1, config('app.timezone'));
        } catch (\Exception $e) {
            $currentFilterDate = $now->copy();
            $selectedYear = $now->year;
            $selectedMonth = $now->month;
        }

        $startOfSelectedMonth = $currentFilterDate->copy()->startOfMonth();
        $endOfSelectedMonth = $currentFilterDate->copy()->endOfMonth();

        $history = Attendance::where('user_id', $user->id)
                            ->whereBetween('date', [$startOfSelectedMonth->toDateString(), $endOfSelectedMonth->toDateString()])
                            ->orderBy('date', 'desc')
                            ->orderBy('check_in', 'desc')
                            ->paginate(10)
                            ->withQueryString();

        $filterData = $this->_getFilterData();

        return view('user.history', array_merge(
            $filterData,
            [
                'history' => $history,
                'selectedYear' => $selectedYear,
                'selectedMonth' => $selectedMonth
            ]
        ));
    }

    public function showAbsenPage()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        $latestAttendance = Attendance::where('user_id', $user->id)
                                ->latest('created_at') // Urutkan berdasarkan waktu pembuatan
                                ->first();
        return view('user.absen', ['attendance' => $latestAttendance]);
    }

    public function login()
    {
        return view('auth.login');
    }

    public function showMapDetail()
    {
        return view('user.mapdetail');
    }
}
