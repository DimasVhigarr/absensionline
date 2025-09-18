<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>Data Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .pagination nav {
            display: flex;
            justify-content: flex-end;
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

        aside::-webkit-scrollbar {
            width: 6px;
        }

        aside::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }
    </style>
</head>

<body class="bg-gray-200 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="bg-[#0a4aa0] w-48 flex-shrink-0 flex flex-col justify-between py-6 px-5 relative shadow-lg">
            <div>
                <img alt="Emblem Logo" class="mb-10 h-16 w-auto mx-auto" src="{{ asset('images/logodlh.png') }}" />
                <nav class="flex flex-col space-y-3 text-white text-sm font-semibold">
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 opacity-100' : 'opacity-70 hover:opacity-100' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.rekap') ? 'bg-blue-700 opacity-100' : 'opacity-70 hover:opacity-100' }}"
                        href="{{ route('admin.rekap') }}">
                        <i class="fas fa-calendar-alt mr-2"></i>Rekap Absensi
                    </a>
                    <a class="py-2 px-3 rounded-md hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.karyawan*') ? 'bg-blue-700 opacity-100' : 'opacity-70 hover:opacity-100' }}"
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
                    <p class="font-bold text-xs truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <p class="text-xs font-normal">Admin</p>
                </a>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-6 overflow-y-auto">
            <h1 class="text-black font-bold text-xl mb-6">
                Data Seluruh Pengguna
            </h1>

            <div class="bg-white rounded-md shadow-md p-4">
                {{-- Bagian Atas: Tombol Tambah dan Form Search --}}
                <div class="flex flex-col sm:flex-row justify-between items-center mb-4">
                    <div class="w-full sm:w-auto mb-2 sm:mb-0">
                        <button onclick="toggleFormPengguna()"
                            class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded text-sm inline-flex items-center">
                            <i class="fas fa-plus mr-2"></i><span>Tambah Pengguna</span>
                        </button>
                    </div>
                    <form id="formSearchPengguna" method="GET" action="{{ route('admin.karyawan') }}"
                        class="flex items-center w-full sm:w-auto">
                        <input
                            class="rounded-l-md px-3 py-2 text-sm border border-gray-300 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 w-full"
                            placeholder="Cari Nama, NIK..." type="search" name="search_pengguna"
                            value="{{ request('search_pengguna') }}" />
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-r-md text-sm focus:outline-none"><i
                                class="fas fa-search"></i></button>
                        @if (request('search_pengguna'))
                            <a href="{{ route('admin.karyawan') }}" class="text-blue-600 text-xs ml-2 hover:underline"
                                title="Hapus Filter">Reset</a>
                        @endif
                    </form>
                </div>

                {{-- Form Tambah Pengguna (Hidden by default) --}}
                <div id="formTambahPengguna" class="hidden bg-gray-50 p-6 rounded-lg mt-6 mb-6 shadow-inner border">
                    <h2 class="text-lg font-bold text-gray-700 mb-4">Formulir Tambah Pengguna Baru</h2>
                    <form method="POST" action="{{ route('admin.karyawan.store') }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('name')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK (16
                                    Karakter)</label>
                                <input type="text" name="nik" id="nik" value="{{ old('nik') }}"
                                    required minlength="16" maxlength="16"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('nik')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('email')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="jabatan"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                                <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('jabatan')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="role"
                                    class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <select name="role" id="role" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                    <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>
                                        Employee</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin
                                    </option>
                                </select>
                                @error('role')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div>
                                <label for="jadwal_kerja_mulai"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jadwal Mulai</label>
                                <input type="time" name="jadwal_kerja_mulai" id="jadwal_kerja_mulai"
                                    value="{{ old('jadwal_kerja_mulai') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('jadwal_kerja_mulai')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="jadwal_kerja_selesai"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jadwal Selesai</label>
                                <input type="time" name="jadwal_kerja_selesai" id="jadwal_kerja_selesai"
                                    value="{{ old('jadwal_kerja_selesai') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('jadwal_kerja_selesai')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div class="mt-6 border-t pt-6">
                                <h3 class="text-md font-bold text-gray-700 mb-2">Penugasan Shift</h3>
                                <p class="text-sm text-gray-500 mb-4">Pilih shift mana saja yang akan dijalani oleh
                                    karyawan ini.</p>
                                <div class="space-y-4">
                                    @forelse ($shiftsByLocation as $locationName => $shifts)
                                        <div>
                                            <h4 class="font-semibold text-gray-700 border-b pb-2">{{ $locationName }}
                                            </h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mt-2">
                                                @foreach ($shifts as $shift)
                                                    <label for="shift-create-{{ $shift->id }}"
                                                        class="flex items-center space-x-3 p-2 border rounded-md hover:bg-gray-50 cursor-pointer">
                                                        <input type="checkbox" name="shifts[]"
                                                            id="shift-create-{{ $shift->id }}"
                                                            value="{{ $shift->id }}"
                                                            class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                            {{ is_array(old('shifts')) && in_array($shift->id, old('shifts')) ? 'checked' : '' }}>
                                                        <div>
                                                            <span
                                                                class="font-medium text-gray-900">{{ $shift->name }}</span>
                                                            <span
                                                                class="block text-xs text-gray-500">{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}
                                                                -
                                                                {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</span>
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-gray-500">Belum ada shift yang dibuat. Silakan buat shift
                                            terlebih dahulu di menu Lokasi Absensi.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div>
                                <label for="password"
                                    class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <input type="password" name="password" id="password" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                                @error('password')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2">
                            </div>
                        </div>
                        <div class="mt-6 text-right space-x-3">
                            <button type="button" onclick="toggleFormPengguna()"
                                class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded">Batal</button>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">Simpan
                                Pengguna</button>
                        </div>
                    </form>
                </div>

                {{-- Notifikasi Sukses/Error --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <strong>Terjadi kesalahan validasi:</strong>
                        <ul class="list-disc list-inside mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tabel Daftar Pengguna --}}
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-xs table-auto">
                        <thead class="bg-gray-100 text-center text-gray-600 sticky top-0 z-10">
                            <tr>
                                <th class="border border-gray-300 px-3 py-2 w-10">No</th>
                                <th class="border border-gray-300 px-3 py-2 w-32">NIK</th>
                                <th class="border border-gray-300 px-3 py-2 ">Nama</th>
                                <th class="border border-gray-300 px-3 py-2 w-32">Jabatan</th>
                                <th class="border border-gray-300 px-3 py-2 w-24">Role</th>
                                <th class="border border-gray-300 px-3 py-2 w-32">Shift Kerja</th>
                                <th class="border border-gray-300 px-3 py-2 ">Email</th>
                                <th class="border border-gray-300 px-3 py-2 w-32">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @forelse ($users as $user)
                                <tr
                                    class="text-center {{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100">
                                    <td class="border border-gray-300 px-3 py-2">
                                        {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                                    <td class="border border-gray-300 px-3 py-2">{{ $user->nik }}</td>
                                    <td class="border border-gray-300 px-3 py-2 text-left">{{ $user->name }}</td>
                                    <td class="border border-gray-300 px-3 py-2">{{ $user->jabatan ?? '-' }}</td>
                                    <td class="border border-gray-300 px-3 py-2">
                                        <span
                                            class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">{{ Str::ucfirst($user->role) }}</span>
                                    </td>
                                    {{-- <td class="border border-gray-300 px-3 py-2">
                                        @if ($user->jadwal_kerja_mulai && $user->jadwal_kerja_selesai)
                                            {{ \Carbon\Carbon::parse($user->jadwal_kerja_mulai)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($user->jadwal_kerja_selesai)->format('H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td> --}}
                                    <td class="border border-gray-300 px-3 py-2 text-left">
                                        @forelse($user->shifts as $shift)
                                            <span class="block">{{ $shift->name }}
                                                ({{ $shift->location->name }})
                                            </span>
                                        @empty
                                            <span class="text-gray-400 italic">Belum ada shift</span>
                                        @endforelse
                                    </td>
                                    <td class="border border-gray-300 px-3 py-2 text-left">{{ $user->email }}</td>
                                    <td class="border border-gray-300 px-3 py-2">
                                        <div class="flex items-center justify-center space-x-1">
                                            <a href="{{ route('admin.karyawan.edit', $user->id) }}"
                                                class="bg-yellow-500 text-white text-xs rounded px-3 py-1.5 hover:bg-yellow-600 inline-flex items-center"><i
                                                    class="fas fa-edit mr-1"></i>Edit</a>
                                            <form action="{{ route('admin.karyawan.destroy', $user->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $user->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 text-white text-xs rounded px-3 py-1.5 hover:bg-red-600 inline-flex items-center"><i
                                                        class="fas fa-trash mr-1"></i>Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="text-center border border-gray-300 px-2 py-10 text-gray-500">Tidak ada
                                        data pengguna yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (isset($users) && $users->hasPages())
                    <div class="mt-4 pagination">
                        {{ $users->links() }}
                    </div>
                @endif
                </section>
        </main>
    </div>
    <script>
        function toggleFormPengguna() {
            const formTambah = document.getElementById('formTambahPengguna');
            const searchContainer = document.getElementById('formSearchPengguna').parentElement; // Mengambil container div
            const daftarPengguna = document.querySelector('.overflow-x-auto'); // Mengambil tabel pengguna

            formTambah.classList.toggle('hidden');
            if (!formTambah.classList.contains('hidden')) {
                searchContainer.classList.add('hidden'); // Sembunyikan container search
                daftarPengguna.classList.add('hidden'); // Sembunyikan tabel
            } else {
                searchContainer.classList.remove('hidden'); // Tampilkan kembali container search
                daftarPengguna.classList.remove('hidden'); // Tampilkan kembali tabel
            }
        }
    </script>

</body>

</html>
