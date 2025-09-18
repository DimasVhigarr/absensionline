<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('name')->paginate(10);
        return view('admin.locations.index', compact('locations'));
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'coordinates' => ['required', 'string', 'regex:/^[-]?\d{1,2}\.\d+,\s*[-]?\d{1,3}\.\d+$/'],
            'radius' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);


        $validatedData['is_active'] = $request->has('is_active');

        Location::create($validatedData);

        return redirect()->route('admin.locations.index')->with('success', 'Lokasi baru berhasil ditambahkan.');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'coordinates' => ['required', 'string', 'regex:/^[-]?\d{1,2}\.\d+,\s*[-]?\d{1,3}\.\d+$/'],
            'radius' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);


        $validatedData['is_active'] = $request->has('is_active');

        $location->update($validatedData);

        return redirect()->route('admin.locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('admin.locations.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}
