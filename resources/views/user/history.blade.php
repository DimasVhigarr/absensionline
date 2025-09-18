<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Riwayat Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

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
        }

        .pagination span[aria-current="page"] span {
            background-color: #0a5eb7;
            color: white;
            border: 1px solid #0a5eb7;
        }

        .pagination a {
            background-color: white;
            color: #0a5eb7;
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

        #mapModal {
            z-index: 1050;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <!-- Header -->
    <nav class="bg-blue-700 flex items-center justify-between px-4 sm:px-6 py-3 shadow-md relative">
        <div class="flex items-center space-x-3">
            <!-- Logo DLH -->
            <img src="{{ asset('images/logodlh.png') }}" alt="Logo DLH Kabupaten Bantul"
                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full" />

            <!-- Nama dan NIK -->
            <div>
                <a href="{{ route('user.profil') }}"
                    class="text-white text-base sm:text-[17px] font-normal leading-tight sm:leading-[20px] underline">
                    {{ Auth::user()->name ?? 'Nama Pengguna' }}
                </a>
                <div class="text-white text-xs sm:text-[11px] font-normal leading-tight sm:leading-[13px] mt-[2px]">
                    NIK: {{ Auth::user()->nik ?? 'NIK Pengguna' }}
                </div>
            </div>
        </div>
        <div
            class="flex items-center space-x-4 sm:space-x-8 text-white text-sm sm:text-[14px] font-semibold leading-tight sm:leading-[16px] relative">
            <a href="{{ route('user.home') }}" class="hover:underline">Home</a>
            <a href="{{ route('user.profil') }}" class="hover:underline">Profil</a>
            <a href="{{ route('user.history') }}" class="border-b-2 border-white pb-[2px]">Riwayat</a>
            <div class="relative">
                <button id="userBtnHistory" aria-label="User menu" class="focus:outline-none">
                    <i class="fas fa-user-circle text-xl sm:text-[24px]"></i>
                </button>
                <div id="userDropdownHistory"
                    class="hidden absolute right-0 top-full mt-1 w-48 bg-gray-200 rounded shadow-lg text-gray-800 z-50">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <p class="font-semibold text-sm">{{ Auth::user()->name ?? 'Nama Pengguna' }}</p>
                        <p class="text-xs truncate">{{ Auth::user()->email ?? 'email@example.com' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="w-full"
                        onsubmit="return confirm('Apakah Anda yakin ingin logout?');">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 text-red-600 text-sm font-semibold py-2 hover:bg-red-100">
                            <i class="fas fa-power-off"></i> LOGOUT
                        </button>
                    </form>
                </div>
            </div>
    </nav>

    <!-- Main container -->
    <main class="flex justify-center mt-6 sm:mt-10 px-4 pb-10">
        <section class="w-full max-w-6xl bg-white border border-gray-300 rounded-lg shadow-md p-4 sm:p-6 relative"
            style="min-height: 500px;">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6 text-center">Riwayat Absensi</h1>

            <form method="GET" action="{{ route('user.history') }}"
                class="flex flex-col sm:flex-row items-center sm:space-x-3 mb-6 space-y-3 sm:space-y-0">
                <div class="w-full sm:w-auto">
                    <select name="month" id="month_filter_history"
                        class="border border-gray-400 rounded text-xs sm:text-sm font-semibold px-3 py-2 w-full focus:ring-blue-500 focus:border-blue-500">
                        @if (isset($monthsForFilter))
                            @foreach ($monthsForFilter as $monthNumber => $monthName)
                                <option value="{{ $monthNumber }}"
                                    {{ $selectedMonth == $monthNumber ? 'selected' : '' }}>
                                    {{ $monthName }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="w-full sm:w-auto">
                    <select name="year" id="year_filter_history"
                        class="border border-gray-400 rounded text-xs sm:text-sm font-semibold px-3 py-2 w-full focus:ring-blue-500 focus:border-blue-500">
                        @if (isset($yearsForFilter))
                            @foreach ($yearsForFilter as $year)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded text-sm">Filter</button>
            </form>

            <div class="space-y-4">
                @forelse ($history as $item)
                    <article class="bg-gray-100 rounded-md p-4 relative border-l-4 {{ $item->borderColorAttribute }}"
                        style="box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-start">
                            <div class="w-full sm:w-1/2 pr-4 mb-4 sm:mb-0 space-y-1">
                                <p class="text-sm font-semibold text-gray-700">{{ $item->formattedDate }}</p>
                                {{-- <p class="text-lg font-bold {{ $item->statusTextColorAttribute }}">
                                    {{ $item->statusDisplay }}</p> --}}
                                {{-- PERUBAHAN TAMPILAN STATUS --}}
                                <div class="flex items-center gap-2">
                                    <p class="text-lg font-bold {{ $item->statusTextColorAttribute }}">
                                        {{ $item->statusDisplay }}
                                    </p>
                                    @if (in_array($item->status, ['sakit', 'izin']))
                                        @if ($item->approval_status == 'pending')
                                            <span
                                                class="text-xs font-semibold bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full">Pending</span>
                                        @elseif ($item->approval_status == 'approved')
                                            <span
                                                class="text-xs font-semibold bg-green-200 text-green-800 px-2 py-1 rounded-full">Approved</span>
                                        @elseif ($item->approval_status == 'rejected')
                                            <span
                                                class="text-xs font-semibold bg-red-200 text-red-800 px-2 py-1 rounded-full">Rejected</span>
                                        @endif
                                    @endif
                                </div>

                                @if ($item->check_in)
                                    <div class="mt-1 space-y-1 text-xs text-gray-600">
                                        <p>Waktu Hadir : <strong
                                                class="font-medium">{{ $item->formattedCheckIn }}</strong></p>

                                        {{-- PERUBAHAN TAMPILAN KETERLAMBATAN --}}
                                        @if ($item->keterangan === 'Terlambat' && $item->durasi_terlambat)
                                            <p class="text-red-600 font-semibold">
                                                ⚠️ Terlambat: {{ $item->durasi_terlambat }}
                                            </p>
                                        @endif

                                        @if ($item->location_check_in)
                                            <div class="flex items-center space-x-2 mt-2">
                                                <span class="text-gray-500">Lokasi Hadir</span>
                                                <button
                                                    onclick="openMapModal('{{ $item->location_check_in }}', 'Lokasi Check-in')"
                                                    class="bg-blue-500 text-white rounded-full h-6 w-6 flex items-center justify-center hover:bg-blue-600 transition shadow"
                                                    title="Lihat Lokasi Check-in">
                                                    <i class="fas fa-map-marked-alt text-xs"></i>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                {{-- @if ($item->status === 'sakit' || $item->status === 'izin')
                                    <p class="text-xs text-gray-500 italic mt-1">
                                        Catatan: {{ $item->notes ?: '-' }}
                                    </p>
                                @endif --}}

                                @if (in_array($item->status, ['sakit', 'izin']))
                                    <p class="text-xs text-gray-500 italic mt-1">
                                        Catatan: {{ $item->notes ?: '-' }}
                                    </p>
                                    @if ($item->approval_status == 'rejected' && $item->rejection_reason)
                                        <p class="text-xs text-red-600 font-semibold mt-1">
                                            Alasan Ditolak: {{ $item->rejection_reason }}
                                        </p>
                                    @endif
                                @endif
                            </div>

                            <div
                                class="w-full sm:w-1/2 sm:text-right sm:pl-4 border-t sm:border-t-0 sm:border-l border-gray-300 pt-4 sm:pt-0">
                                @if ($item->check_out)
                                    <div class="space-y-1 text-xs text-gray-600">
                                        <p>Waktu Pulang : <strong
                                                class="font-medium">{{ $item->formattedCheckOut }}</strong></p>
                                        @if ($item->keterangan_pulang)
                                            @php
                                                // Logika pewarnaan status pulang tetap sama
                                                $colorClass = 'text-green-600'; // Default untuk Tepat Waktu
                                                if (str_contains($item->keterangan_pulang, 'Cepat')) {
                                                    $colorClass = 'text-orange-500';
                                                } elseif (
                                                    str_contains($item->keterangan_pulang, 'Sakit') ||
                                                    str_contains($item->keterangan_pulang, 'Izin')
                                                ) {
                                                    $colorClass = 'text-yellow-600';
                                                }
                                            @endphp
                                            <p class="{{ $colorClass }} font-semibold">
                                                Status: {{ $item->keterangan_pulang }}
                                            </p>
                                        @endif
                                        @if ($item->location_check_out)
                                            <div class="flex items-center sm:justify-end space-x-2 mt-2">
                                                <span class="text-gray-500">Lokasi Pulang</span>
                                                <button
                                                    onclick="openMapModal('{{ $item->location_check_out }}', 'Lokasi Check-out')"
                                                    class="bg-purple-500 text-white rounded-full h-6 w-6 flex items-center justify-center hover:bg-purple-600 transition shadow"
                                                    title="Lihat Lokasi Check-out">
                                                    <i class="fas fa-map-marked-alt text-xs"></i>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    @if ($item->status === 'hadir')
                                        <p class="text-xs text-gray-500 italic">Belum Absen Pulang</p>
                                    @else
                                        <p class="text-xs text-gray-500 italic">-</p>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="text-center text-gray-500 py-10">
                        <p class="text-lg">Tidak ada riwayat absensi untuk periode ini.</p>
                    </div>
                @endforelse
            </div>

            @if (isset($history) && $history->hasPages())
                <div class="mt-6 pagination">
                    {{ $history->appends(request()->except('page'))->links() }}
                </div>
            @endif
        </section>
    </main>

    <!-- Modal Peta -->
    <div id="mapModal" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl h-[80vh] flex flex-col">
            <div class="flex justify-between items-center p-3 border-b">
                <h3 id="mapModalTitle" class="font-semibold text-gray-800">Detail Lokasi</h3>
                <button onclick="closeMapModal()" class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
            </div>
            <div id="modalMapContainer" class="w-full flex-grow"></div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        let modalMap;

        function openMapModal(coordsString, title) {
            if (!coordsString) return;
            const coords = coordsString.split(',');
            const lat = parseFloat(coords[0]);
            const lon = parseFloat(coords[1]);
            if (isNaN(lat) || isNaN(lon)) return;
            const modal = document.getElementById('mapModal');
            const modalTitle = document.getElementById('mapModalTitle');
            if (modalTitle) modalTitle.textContent = title || 'Detail Lokasi';
            if (modal) modal.classList.remove('hidden');
            if (modalMap) {
                modalMap.setView([lat, lon], 16);
            } else {
                modalMap = L.map('modalMapContainer').setView([lat, lon], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(modalMap);
            }
            modalMap.eachLayer(function(layer) {
                if (layer instanceof L.Marker) modalMap.removeLayer(layer);
            });
            L.marker([lat, lon]).addTo(modalMap);
            setTimeout(() => {
                if (modalMap) modalMap.invalidateSize();
            }, 10);
        }

        function closeMapModal() {
            const modal = document.getElementById('mapModal');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const userBtnHistory = document.getElementById('userBtnHistory');
            const userDropdownHistory = document.getElementById('userDropdownHistory');
            if (userBtnHistory && userDropdownHistory) {
                userBtnHistory.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userDropdownHistory.classList.toggle('hidden');
                });
                document.addEventListener('click', (e) => {
                    if (!userDropdownHistory.classList.contains('hidden') && !userBtnHistory.contains(e
                            .target) && !userDropdownHistory.contains(e.target)) {
                        userDropdownHistory.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>

</html>
