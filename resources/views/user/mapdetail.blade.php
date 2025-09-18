<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Peta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        #mapDetail {
            height: calc(100vh - 56px); /* Full height minus navbar */
            width: 100%;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
<nav class="bg-blue-700 flex items-center justify-between px-4 sm:px-6 py-3 shadow-md relative">
    <div class="flex items-center space-x-3">
        <!-- Logo DLH -->
        <img
            src="{{ asset('images/logodlh.png') }}"
            alt="Logo DLH Kabupaten Bantul"
            class="w-10 h-10 sm:w-12 sm:h-12 rounded-full"
        />
        
        <!-- Nama dan NIK -->
        <div>
            <a href="{{ route('user.profil') }}"
                class="text-white text-base sm:text-[17px] font-normal leading-tight sm:leading-[20px] underline">
                {{ Auth::user()->name ?? 'Nama Pengguna' }}
            </a>
            <div class="text-white text-xs sm:text-[11px] font-normal leading-tight sm:leading-[13px] mt-[2px]">
                NIK: {{ Auth::user()->nip ?? 'NIK Pengguna' }}
            </div>
        </div>
    </div>
        <div class="flex items-center space-x-4 sm:space-x-8 text-white text-sm sm:text-[14px] font-semibold leading-tight sm:leading-[16px] relative">
            <a href="{{ route('user.home') }}" class="hover:underline">Home</a>
            <a href="{{ route('user.profil') }}" class="hover:underline">Profil</a>
            <a href="{{ route('user.history') }}" class="hover:underline">Riwayat</a>
            <div class="relative">
                <button id="userBtnMap" aria-label="User menu" class="focus:outline-none">
                    <i class="fas fa-user-circle text-xl sm:text-[24px]"></i>
                </button>
                <div id="userDropdownMap"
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
        </div>
    </nav>

    <!-- Kontainer Peta -->
    <div id="mapDetail"></div>

    <!-- Tombol Kembali -->
    <a href="{{ url()->previous() }}"
    style="position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%);
            z-index: 9999; background: #2563eb; color: white; 
            padding: 12px 24px; border-radius: 8px; text-decoration: none;
            font-weight: bold; font-size: 16px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
    ← Kembali
    </a>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        function initMap() {
            if (!navigator.geolocation) {
                alert("Geolocation tidak didukung oleh browser Anda.");
                return;
            }

            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                const acc = position.coords.accuracy;

                const map = L.map('mapDetail').setView([lat, lon], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                L.marker([lat, lon]).addTo(map)
                    .bindPopup(`<b>Lokasi Anda Saat Ini</b><br>Akurasi: ${acc.toFixed(0)} meter`).openPopup();

                L.circle([lat, lon], {
                    radius: acc
                }).addTo(map);

            }, (error) => {
                let message = "Gagal memuat peta: ";
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        message += "Izin lokasi ditolak.";
                        break;
                    case error.POSITION_UNAVAILABLE:
                        message += "Informasi lokasi tidak tersedia.";
                        break;
                    case error.TIMEOUT:
                        message += "Permintaan lokasi timeout.";
                        break;
                    default:
                        message += "Kesalahan tidak diketahui.";
                        break;
                }
                alert(message);
                console.error("Geolocation Error:", error);
            }, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            });
        }

        document.addEventListener("DOMContentLoaded", () => {
            initMap();

            const userBtnMap = document.getElementById('userBtnMap');
            const userDropdownMap = document.getElementById('userDropdownMap');

            if (userBtnMap && userDropdownMap) {
                userBtnMap.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userDropdownMap.classList.toggle('hidden');
                });

                document.addEventListener('click', (e) => {
                    if (!userDropdownMap.classList.contains('hidden') &&
                        !userBtnMap.contains(e.target) &&
                        !userDropdownMap.contains(e.target)) {
                        userDropdownMap.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
