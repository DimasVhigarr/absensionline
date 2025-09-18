<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>Lokasi Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    {{-- Plugin Geocoder CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar for sidebar */
        aside::-webkit-scrollbar {
            width: 6px;
        }

        aside::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        /* Pagination Styles */
        .pagination nav {
            display: flex;
            justify-content: flex-end;
            padding-top: 1rem;
        }

        .pagination span[aria-current="page"] span,
        .pagination a {
            padding: 0.5rem 0.75rem;
            margin-left: 0.25rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            /* text-xs */
        }

        .pagination span[aria-current="page"] span {
            background-color: #0a4aa0;
            color: white;
            border: 1px solid #0a4aa0;
        }

        .pagination a {
            background-color: white;
            color: #0a4aa0;
            border: 1px solid #ddd;
        }

        .pagination a:hover {
            background-color: #f0f0f0;
        }

        .pagination span[aria-disabled="true"] span {
            color: #ccc;
            border: 1px solid #ddd;
            background-color: white;
        }

        .table-fixed th,
        .table-fixed td {
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-all;
        }
    </style>
</head>

<body class="bg-gray-200">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="bg-[#0a4aa0] w-48 flex-shrink-0 flex flex-col justify-between py-6 px-5 relative shadow-lg">
            <div>
                <img alt="Emblem Logo" class="mb-10 h-16 w-auto mx-auto" src="{{ asset('images/logodlh.png') }}" />
                <nav class="flex flex-col space-y-3 text-white text-sm font-semibold">
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 opacity-100' : 'opacity-70' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.rekap') ? 'bg-blue-700 opacity-100' : 'opacity-70' }}"
                        href="{{ route('admin.rekap') }}">
                        <i class="fas fa-calendar-alt mr-2"></i>Rekap Absensi
                    </a>
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.karyawan') ? 'bg-blue-700 opacity-100' : 'opacity-70' }}"
                        href="{{ route('admin.karyawan') }}">
                        <i class="fas fa-users mr-2"></i>Data Karyawan
                    </a>
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.locations*') ? 'bg-blue-700 opacity-100' : 'opacity-70' }}"
                        href="{{ route('admin.locations.index') }}">
                        <i class="fas fa-map-marker mr-2"></i>Lokasi Absensi
                    </a>
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.approvals.*') ? 'bg-blue-700 opacity-100' : 'opacity-70' }}"
                        href="{{ route('admin.approvals.index') }}">
                        <i class="fas fa-file mr-2"></i>Persetujuan Absensi
                    </a>
                </nav>
            </div>
            <div class="mt-auto">
                <a href="{{ route('admin.profil') }}"
                    class="block bg-gray-200 hover:bg-gray-300 rounded-lg px-3 py-2 text-center w-full text-gray-700">
                    <p class="font-bold text-xs truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs font-normal">Admin</p>
                </a>
            </div>
        </aside>

        <main class="flex-1 p-6">
            <h1 class="text-gray-800 font-bold text-2xl mb-6">Edit Lokasi Absensi</h1>

            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-lg font-bold mb-4">Form Edit Lokasi: {{ $location->name }}</h2>

                <form action="{{ route('admin.locations.update', $location->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama & Radius --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lokasi</label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', $location->name) }}"
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
                                required>
                        </div>
                        <div>
                            <label for="radius" class="block text-sm font-medium text-gray-700">Radius (meter)</label>
                            <input type="number" name="radius" id="radius"
                                value="{{ old('radius', $location->radius) }}"
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
                                required>
                        </div>
                    </div>

                    {{-- MAP UNTUK MENGUBAH LOKASI --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Pilih Lokasi di Peta</label>
                        {{-- Kita lewatkan koordinat yang ada melalui data-attribute --}}
                        <div id="edit-map-container" class="mt-1" style="height: 350px; z-index: 1;"
                            data-coordinates="{{ $location->coordinates }}">
                        </div>
                    </div>

                    {{-- KOORDINAT (terisi otomatis) --}}
                    <div class="mb-4">
                        <label for="coordinates" class="block text-sm font-medium text-gray-700">Koordinat (Latitude,
                            Longitude)</label>
                        <input type="text" name="coordinates" id="coordinates"
                            value="{{ old('coordinates', $location->coordinates) }}"
                            class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100"
                            required readonly>
                    </div>

                    {{-- ALAMAT --}}
                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">{{ old('address', $location->address) }}</textarea>
                    </div>

                    {{-- STATUS AKTIF --}}
                    <div class="flex items-start mb-4">
                        <div class="flex items-center h-5">
                            <input id="is_active" name="is_active" type="checkbox" value="1"
                                @if (old('is_active', $location->is_active)) checked @endif
                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_active" class="font-medium text-gray-700">Aktifkan Lokasi Ini</label>
                        </div>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="text-right">
                        <a href="{{ route('admin.locations.index') }}"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded mr-2">
                            Kembali
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    {{-- JS Libraries --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    {{-- Custom JS for Edit Map --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil elemen-elemen yang dibutuhkan
            const mapContainer = document.getElementById('edit-map-container');
            const coordinatesInput = document.getElementById('coordinates');
            const initialCoordinates = mapContainer.dataset.coordinates;

            let editMap, editMarker;

            // Tentukan koordinat awal
            let startLat, startLng;
            if (initialCoordinates) {
                [startLat, startLng] = initialCoordinates.split(',').map(Number);
            } else {
                // Fallback jika tidak ada koordinat, default ke Yogyakarta
                startLat = -7.7828;
                startLng = 110.3671;
            }

            // Inisialisasi peta
            editMap = L.map(mapContainer).setView([startLat, startLng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(editMap);

            // Tambahkan marker awal di lokasi yang sudah ada
            editMarker = L.marker([startLat, startLng]).addTo(editMap);

            // Fungsi untuk mengupdate marker dan input
            function updateEditMarkerAndInput(lat, lng) {
                editMarker.setLatLng([lat, lng]);
                editMap.panTo([lat, lng]);
                coordinatesInput.value = `${lat.toFixed(7)},${lng.toFixed(7)}`;
            }

            // Tambahkan kontrol pencarian
            L.Control.geocoder({
                    defaultMarkGeocode: false
                })
                .on('markgeocode', function(e) {
                    const {
                        lat,
                        lng
                    } = e.geocode.center;
                    updateEditMarkerAndInput(lat, lng);
                })
                .addTo(editMap);

            // Event listener saat peta diklik
            editMap.on('click', function(e) {
                const {
                    lat,
                    lng
                } = e.latlng;
                updateEditMarkerAndInput(lat, lng);
            });
        });
    </script>
</body>

</html>
