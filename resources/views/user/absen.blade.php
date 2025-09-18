<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>Absen Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
</head>

<body class="bg-white font-sans min-h-screen flex flex-col">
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
            <a href="{{ route('user.home') }}" class="border-b-2 border-white pb-[2px]">Home</a>
            <a href="{{ route('user.profil') }}" class="hover:underline">Profil</a>
            <a href="{{ route('user.history') }}" class="hover:underline">Riwayat</a>
            <button id="userBtn" aria-label="User menu" class="focus:outline-none">
                <i class="fas fa-user-circle text-xl sm:text-[24px]"></i>
            </button>
            <div id="userDropdown"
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

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-xl p-12 text-center flex flex-col items-center">
            @if (isset($attendance))
                @php
                    // Logika untuk menentukan teks tampilan berdasarkan data dari controller
                    $judul = 'Absen ' . ucfirst($attendance->status);
                    $keterangan = $attendance->keterangan; // Tepat Waktu atau Terlambat

                    if ($attendance->status == 'izin' || $attendance->status == 'sakit') {
                        $judul = 'Pengajuan ' . ucfirst($attendance->status);
                        if ($attendance->approval_status == 'pending') {
                            $keterangan = '(Menunggu Persetujuan Admin)';
                        }
                    } elseif (str_contains($attendance->keterangan_pulang, 'Pulang')) {
                        $judul = 'Absen Pulang';
                        $keterangan = '(' . $attendance->keterangan_pulang . ')';
                    }

                    $waktu = $attendance->check_in ? $attendance->check_in->format('H:i:s') : '--:--:--';
                    $tanggal = $attendance->date
                        ? $attendance->date->isoFormat('dddd, D MMMM Y')
                        : 'Tanggal tidak valid';
                @endphp

                <div class="mb-8">
                    <img src="{{ asset('images/berhasil.png') }}" alt="Berhasil" class="mx-auto" />
                </div>
                <h1 class="text-4xl font-semibold text-gray-800 mb-4">
                    {{ $judul }}
                </h1>
                <p class="text-gray-600 font-mono text-2xl mb-2">{{ $waktu }}</p>
                <p class="text-green-500 text-lg mb-6">{{ $tanggal }}</p>
                <p class="text-gray-700 italic mb-10">
                    Berhasil melakukan absensi dengan status "{{ $keterangan ?? ucfirst($attendance->status) }}"
                </p>
            @else
                <h1 class="text-4xl font-semibold text-gray-800 mb-4">Data Tidak Ditemukan</h1>
                <p class="text-gray-700 italic mb-10">Tidak dapat menemukan data absensi terakhir Anda.</p>
            @endif

            <a href="{{ route('user.home') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-10 py-4 rounded transition text-lg">
                Kembali ke Halaman Utama
            </a>
        </div>
    </main>
</body>

</html>
