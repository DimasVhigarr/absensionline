<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Location;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;
        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) + cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        return $angle * $earthRadius;
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'jenis_absen' => ['required', 'string', Rule::in(['hadir', 'pulang'])],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric'],
            'selected_option' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $userLat = (float) $validatedData['latitude'];
        $userLon = (float) $validatedData['longitude'];
        $appTimezone = config('app.timezone');
        $now = Carbon::now($appTimezone);

        if ($validatedData['jenis_absen'] === 'hadir') {
            if (Attendance::where('user_id', $user->id)->whereNull('check_out')->exists()) {
                return response()->json(['error' => true, 'message' => 'Anda harus absen pulang dari sesi sebelumnya.'], 400);
            }
            if (Attendance::where('user_id', $user->id)->whereDate('date', $now->toDateString())->whereNotNull('check_out')->exists()) {
                return response()->json(['error' => true, 'message' => 'Anda sudah menyelesaikan sesi kerja untuk hari ini.'], 400);
            }
            $activeShift = null;
            $jadwalMasukShift = null;
            $userShifts = $user->shifts()->with('location')->get();
            $candidateShifts = [];
            foreach ($userShifts as $shift) {
                if (!$shift->location || !$shift->location->is_active) continue;
                $startToday = Carbon::parse($shift->start_time, $appTimezone)->setDateFrom($now);
                $endToday = Carbon::parse($shift->end_time, $appTimezone)->setDateFrom($now);
                if ($shift->is_overnight && $startToday->gt($endToday)) $endToday->addDay();
                $windowStartToday = $startToday->copy()->subMinutes(30);
                if ($now->between($windowStartToday, $endToday)) $candidateShifts[] = ['shift' => $shift, 'start_instance' => $startToday];
                if ($shift->is_overnight) {
                    $startYesterDay = Carbon::parse($shift->start_time, $appTimezone)->setDateFrom($now->copy()->subDay());
                    $endYesterday = Carbon::parse($shift->end_time, $appTimezone)->setDateFrom($now);
                    $windowStartYesterDay = $startYesterDay->copy()->subMinutes(30);
                    if ($now->between($windowStartYesterDay, $endYesterday)) $candidateShifts[] = ['shift' => $shift, 'start_instance' => $startYesterDay];
                }
            }
            if (!empty($candidateShifts)) {
                usort($candidateShifts, fn($a, $b) => abs($a['start_instance']->getTimestamp() - $now->getTimestamp()) <=> abs($b['start_instance']->getTimestamp() - $now->getTimestamp()));
                $bestMatch = $candidateShifts[0];
                $activeShift = $bestMatch['shift'];
                $jadwalMasukShift = $bestMatch['start_instance'];
            }
            if (!$activeShift) return response()->json(['error' => true, 'message' => 'Saat ini bukan waktu untuk melakukan absensi masuk (di luar jam shift).'], 400);
            if (!$activeShift->location) return response()->json(['error' => true, 'message' => 'Kesalahan konfigurasi: Shift tidak terhubung ke lokasi.'], 500);
            if ($this->calculateDistance($userLat, $userLon, $activeShift->location->latitude, $activeShift->location->longitude) > $activeShift->location->radius) {
                return response()->json(['error' => true, 'message' => "Anda di luar radius lokasi ({$activeShift->location->name})."], 403);
            }

            $statusInput = strtolower($validatedData['selected_option']);
            $keteranganForDb = null;
            $durasiTerlambat = null;
            $approvalStatus = 'approved';
            $notes = null;
            $checkOutTime = null;
            if (in_array($statusInput, ['sakit', 'izin'])) {
                $approvalStatus = 'pending';
                $checkOutTime = $now;
                $notes = 'Pengajuan ' . ucfirst($statusInput) . ', menunggu persetujuan.';
            } else {
                $batasToleransiTerlambat = $jadwalMasukShift->copy()->addMinutes(1);
                if ($now->isAfter($batasToleransiTerlambat)) {
                    $keteranganForDb = 'Terlambat';
                    $durasiTerlambat = $now->diff($jadwalMasukShift)->format('%H:%I:%S');
                } else {
                    $keteranganForDb = 'Tepat Waktu';
                }
            }
            Attendance::create(['user_id' => $user->id, 'shift_id' => $activeShift->id, 'check_in' => $now, 'check_out' => $checkOutTime, 'date' => $now->toDateString(), 'status' => $statusInput, 'keterangan' => $keteranganForDb, 'durasi_terlambat' => $durasiTerlambat, 'location_check_in' => "{$validatedData['latitude']},{$validatedData['longitude']}", 'accuracy_check_in' => $validatedData['accuracy'] ?? null, 'notes' => $notes, 'approval_status' => $approvalStatus]);

            return response()->json(['success' => true, 'message' => 'Data absensi berhasil diproses']);
        }
        elseif ($validatedData['jenis_absen'] === 'pulang') {
            $openAttendance = Attendance::with('shift.location')->where('user_id', $user->id)->whereNull('check_out')->latest('check_in')->first();
            if (!$openAttendance) return response()->json(['error' => true, 'message' => 'Tidak ditemukan sesi absen hadir yang aktif.'], 400);

            $statusPulang = strtolower($validatedData['selected_option']);
            if (in_array($statusPulang, ['sakit', 'izin'])) {
                $openAttendance->update(['check_out' => $now, 'location_check_out' => "{$validatedData['latitude']},{$validatedData['longitude']}", 'accuracy_check_out' => $validatedData['accuracy'] ?? null, 'status' => $statusPulang, 'approval_status' => 'pending', 'notes' => 'Mengajukan pulang karena ' . ucfirst($statusPulang) . ', menunggu persetujuan.', 'keterangan_pulang' => 'Pulang karena ' . ucfirst($statusPulang)]);
            } else {
                if ($openAttendance->shift) {
                    $keteranganTampilan = $now->lt(Carbon::parse($openAttendance->shift->end_time, $appTimezone)->setDateFrom($now)) ? 'Pulang Cepat' : 'Pulang Tepat Waktu';
                } else {
                    $keteranganTampilan = 'Pulang';
                }
                $openAttendance->update(['check_out' => $now, 'location_check_out' => "{$validatedData['latitude']},{$validatedData['longitude']}", 'accuracy_check_out' => $validatedData['accuracy'] ?? null, 'keterangan_pulang' => $keteranganTampilan]);
            }

            return response()->json(['success' => true, 'message' => 'Data absensi berhasil diproses']);
        }

        return response()->json(['error' => true, 'message' => 'Jenis absen tidak valid.'], 400);
    }
}
