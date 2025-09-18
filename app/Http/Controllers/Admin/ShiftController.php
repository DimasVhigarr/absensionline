<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    /**
     * Menampilkan daftar shift untuk lokasi tertentu.
     */
    public function index(Location $location)
    {
        $shifts = $location->shifts()->orderBy('start_time')->get();
        return view('admin.shifts.index', compact('location', 'shifts'));
    }



    /**
     * Menyimpan shift baru ke database.
     */
    public function store(Request $request, Location $location)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'is_overnight' => 'nullable|boolean',
        ]);

        // Otomatis atur is_overnight jika tidak dicentang
        $validatedData['is_overnight'] = $request->has('is_overnight');

        // Menggunakan relasi untuk membuat shift, location_id akan terisi otomatis
        $location->shifts()->create($validatedData);

        return redirect()->route('admin.locations.shifts.index', $location)
                         ->with('success', 'Shift baru berhasil ditambahkan.');
    }



    /**
     * Mengupdate shift di database.
     */
    public function update(Request $request, Shift $shift)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'is_overnight' => 'nullable|boolean',
        ]);

        $validatedData['is_overnight'] = $request->has('is_overnight');

        $shift->update($validatedData);

        return redirect()->route('admin.locations.shifts.index', $shift->location)
                         ->with('success', 'Shift berhasil diperbarui.');
    }

    /**
     * Menghapus shift dari database.
     */
    public function destroy(Shift $shift)
    {
        $location = $shift->location; // Simpan lokasi sebelum dihapus untuk redirect
        $shift->delete();

        return redirect()->route('admin.locations.shifts.index', $location)
                         ->with('success', 'Shift berhasil dihapus.');
    }
}
