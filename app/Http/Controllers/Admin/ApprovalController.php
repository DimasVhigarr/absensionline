<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Validation\Rule;

class ApprovalController extends Controller
{
    /**
     * Menampilkan daftar pengajuan absensi (Sakit & Izin).
     */
    public function index(Request $request)
    {
        $currentStatus = $request->query('status', 'pending');

        // Query dasar
        $query = Attendance::with('user', 'shift');

        // Filter berdasarkan approval_status dari tab yang aktif
        $query->where('approval_status', $currentStatus);

        // ================= PERUBAHAN LOGIKA KUNCI =================
        // Jika tab bukan 'rejected', kita hanya cari yang statusnya sakit atau izin.
        // Untuk tab 'rejected', kita tidak perlu filter status ini, karena statusnya sudah diubah menjadi 'alpha'.
        if (in_array($currentStatus, ['pending', 'approved'])) {
            $query->whereIn('status', ['sakit', 'izin']);
        }
        // ==========================================================

        $attendances = $query->orderBy('date', 'desc')
                             ->orderBy('created_at', 'desc')
                             ->paginate(10);

        // Perbaiki juga logika untuk menghitung jumlah di setiap tab
        $counts = [
            'pending' => Attendance::whereIn('status', ['sakit', 'izin'])->where('approval_status', 'pending')->count(),
            'approved' => Attendance::whereIn('status', ['sakit', 'izin'])->where('approval_status', 'approved')->count(),
            // Untuk rejected, kita hitung semua yang approval_status-nya 'rejected'
            'rejected' => Attendance::where('approval_status', 'rejected')->count(),
        ];

        return view('admin.approvals.index', compact('attendances', 'counts', 'currentStatus'));
    }

    /**
     * Memproses persetujuan (approve atau reject).
     */
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'action' => ['required', Rule::in(['approve', 'reject'])],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->action === 'approve') {
            $attendance->approval_status = 'approved';
            $attendance->notes = 'Disetujui oleh Admin.';
            $message = 'Pengajuan berhasil disetujui.';
        } else { // Jika admin menekan tombol "Reject"
            $attendance->approval_status = 'rejected';
            $attendance->status = 'alpha'; // Ubah status menjadi Alpha
            $attendance->rejection_reason = $request->rejection_reason;
            $attendance->notes = 'Ditolak oleh Admin dan dicatat sebagai Alpha.';
            $message = 'Pengajuan berhasil ditolak dan dicatat sebagai Alpha.';
        }

        $attendance->save();

        return redirect()->back()->with('success', $message);
    }
}
