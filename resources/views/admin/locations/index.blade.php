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
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.locations.index*') ? 'bg-blue-700 opacity-100' : 'opacity-70' }}"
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

        <!-- Main content -->
        <main class="flex-1 p-6 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-gray-800 font-bold text-2xl">Kelola Lokasi Absensi</h1>
                {{-- Tombol untuk menampilkan form tambah --}}
                <button onclick="showCreateFormAndInitMap()"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors text-sm flex items-center">
                    <i class="fas fa-plus mr-2"></i>Tambah Lokasi Baru
                </button>
            </div>

            {{-- Form Tambah (Hidden by default) --}}
            <div id="form-tambah-lokasi" class="hidden bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-lg font-bold mb-4">Form Tambah Lokasi</h2>

                {{-- Menampilkan Pesan Error Validasi --}}
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <span class="block sm:inline">Ada beberapa masalah dengan input Anda.</span>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.locations.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Nama Lokasi & Radius --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Nama
                                    Lokasi</label>
                                <input type="text" name="name" id="name"
                                    class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
                                    required>
                            </div>
                            <div>
                                <label for="radius" class="block text-sm font-medium text-gray-700">Radius
                                    (meter)</label>
                                <input type="number" name="radius" id="radius"
                                    class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
                                    value="20" required>
                            </div>
                        </div>

                        {{-- Input Koordinat (akan terisi otomatis) --}}
                        <div class="mb-4">
                            <label for="coordinates" class="block text-sm font-medium text-gray-700">Koordinat
                                (Latitude, Longitude)</label>
                            <input type="text" name="coordinates" id="coordinates"
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 bg-gray-100"
                                required readonly placeholder="Pilih lokasi dari peta">
                            <p class="text-xs text-gray-500 mt-1">Kolom ini akan terisi otomatis saat Anda klik di peta.
                            </p>
                        </div>

                        {{-- MAP UNTUK MEMILIH LOKASI --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Pilih Lokasi di Peta</label>
                            <div id="create-map-container" class="mt-1" style="height: 300px; z-index: 1;"></div>
                        </div>
                        {{-- Alamat (Opsional) --}}
                        <div class="mb-4">
                            <label for="address" class="block text-sm font-medium text-gray-700">Detail Alamat
                                (Opsional)</label>
                            <textarea name="address" id="address" rows="3"
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">{{ old('address') }}</textarea>
                        </div>

                    </div>



                    {{-- Status Aktif --}}
                    <div class="flex items-start mb-4">
                        <div class="flex items-center h-5">
                            <input id="is_active" name="is_active" type="checkbox" value="1" checked
                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_active" class="font-medium text-gray-700">Aktifkan Lokasi Ini</label>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="text-right">
                        <button type="button" onclick="hideCreateFormAndDestroyMap()"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded mr-2">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            <div id="map-modal"
                class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex justify-center items-center">
                <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-2/3 lg:w-1/2">
                    <div class="flex justify-between items-center border-b p-4">
                        <h3 id="map-modal-title" class="text-lg font-semibold text-gray-800">Lokasi Peta</h3>
                        <button id="close-map-modal" class="text-gray-500 hover:text-gray-800">&times;</button>
                    </div>
                    <div class="p-4">
                        {{-- Di div inilah peta akan ditampilkan --}}
                        <div id="map-container" style="height: 400px;"></div>
                    </div>
                </div>
            </div>

            {{-- Tabel untuk menampilkan daftar lokasi --}}
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr
                            class="text-left text-xs font-semibold tracking-wider text-gray-500 uppercase border-b bg-gray-50">
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Koordinat</th>
                            <th class="px-6 py-3">Radius (m)</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse($locations as $location)
                            <tr class="text-gray-700">
                                <td class="px-6 py-4">{{ $location->name }}</td>
                                <td class="px-6 py-4">
                                    <a href="#"
                                        class="text-blue-600 hover:underline hover:font-semibold cursor-pointer open-map-modal"
                                        data-coordinates="{{ $location->coordinates }}"
                                        data-name="{{ $location->name }}">
                                        {{ $location->coordinates }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">{{ $location->radius }}</td>
                                {{-- (Kolom status dan aksi tetap sama) --}}
                                <td class="px-6 py-4">
                                    @if ($location->is_active)
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                    @else
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">

                                    <a href="{{ route('admin.locations.shifts.index', $location) }}"
                                        class="text-green-600 hover:text-green-900 mr-3">
                                        Kelola Shift ({{ $location->shifts()->count() }})
                                    </a>

                                    <a href="{{ route('admin.locations.edit', $location) }}"
                                        class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>

                                    <form action="{{ route('admin.locations.destroy', $location) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Yakin ingin menghapus lokasi ini? Semua shift di dalamnya juga akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada lokasi yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    {{-- Plugin Geocoder JS --}}
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil elemen-elemen modal
            const mapModal = document.getElementById('map-modal');
            const closeModalButton = document.getElementById('close-map-modal');
            const mapModalTitle = document.getElementById('map-modal-title');
            const mapContainer = document.getElementById('map-container');

            // Variabel global untuk menyimpan instance map agar bisa dihancurkan nanti
            let map = null;

            // Tambahkan event listener untuk semua link/tombol pembuka modal
            document.querySelectorAll('.open-map-modal').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault(); // Mencegah link berpindah halaman

                    // Ambil data dari atribut data-*
                    const coordinates = this.dataset.coordinates;
                    const locationName = this.dataset.name;

                    // Update judul modal
                    mapModalTitle.textContent = `Lokasi: ${locationName}`;

                    // Tampilkan modal
                    mapModal.classList.remove('hidden');

                    // PENTING: Hancurkan instance map lama jika ada untuk mencegah error
                    if (map) {
                        map.remove();
                        map = null;
                    }

                    // Pecah string koordinat menjadi latitude dan longitude
                    const [lat, lng] = coordinates.split(',').map(Number);

                    // Inisialisasi map baru di dalam container
                    map = L.map(mapContainer).setView([lat, lng], 16); // Angka 16 adalah level zoom

                    // Tambahkan layer peta dari OpenStreetMap (gratis)
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    // Tambahkan penanda (marker) di lokasi
                    L.marker([lat, lng]).addTo(map)
                        .bindPopup(`<b>${locationName}</b><br>${coordinates}`)
                        .openPopup();
                });
            });

            // Fungsi untuk menutup modal
            function closeModal() {
                mapModal.classList.add('hidden');
                // Hancurkan map saat modal ditutup
                if (map) {
                    map.remove();
                    map = null;
                }
            }

            // Event listener untuk tombol close
            closeModalButton.addEventListener('click', closeModal);

            // Event listener untuk menutup modal saat mengklik area di luar modal
            mapModal.addEventListener('click', function(event) {
                if (event.target === mapModal) {
                    closeModal();
                }
            });
        });


        // ====================================================================
        // SKRIP UNTUK PETA DI FORM TAMBAH LOKASI
        // ====================================================================

        // Variabel global untuk peta dan marker di form create
        let createMap = null;
        let createMarker = null;

        // Fungsi untuk mengupdate marker dan input field
        function updateMarkerAndInput(lat, lng) {
            // Perbarui posisi marker
            if (createMarker) {
                createMarker.setLatLng([lat, lng]);
            } else {
                createMarker = L.marker([lat, lng]).addTo(createMap);
            }
            // Pindahkan view peta ke marker
            createMap.panTo([lat, lng]);
            // Perbarui nilai input koordinat
            const coordinatesInput = document.getElementById('coordinates');
            // Membatasi angka desimal agar tidak terlalu panjang
            coordinatesInput.value = `${lat.toFixed(7)},${lng.toFixed(7)}`;
        }

        // Fungsi untuk menampilkan form dan menginisialisasi peta
        function showCreateFormAndInitMap() {
            document.getElementById('form-tambah-lokasi').classList.remove('hidden');

            // Hancurkan map lama jika ada
            if (createMap) {
                createMap.remove();
                createMap = null;
            }

            // Inisialisasi peta baru
            // Default view diatur ke Tugu Yogyakarta
            createMap = L.map('create-map-container').setView([-7.7828, 110.3671], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(createMap);

            // Tambahkan kontrol pencarian (Geocoder)
            L.Control.geocoder({
                    defaultMarkGeocode: false // Kita akan handle marker secara manual
                })
                .on('markgeocode', function(e) {
                    const {
                        lat,
                        lng
                    } = e.geocode.center;
                    updateMarkerAndInput(lat, lng);
                })
                .addTo(createMap);

            // Event listener saat peta diklik
            createMap.on('click', function(e) {
                const {
                    lat,
                    lng
                } = e.latlng;
                updateMarkerAndInput(lat, lng);
            });
        }

        // Fungsi untuk menyembunyikan form dan menghancurkan peta
        function hideCreateFormAndDestroyMap() {
            document.getElementById('form-tambah-lokasi').classList.add('hidden');
            if (createMap) {
                createMap.remove();
                createMap = null;
                createMarker = null; // Reset juga markernya
            }
        }
    </script>
</body>

</html>
