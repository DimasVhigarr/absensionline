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

                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                <div class="bg-gray-50 p-6 rounded-lg mt-6 mb-6 shadow-inner border">
                    <h2 class="text-lg font-bold text-gray-700 mb-4">Formulir Edit Data Karyawan</h2>
                    <form method="POST" action="{{ route('admin.karyawan.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name"
                                    value="{{ old('name', $user->name) }}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('name')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK (16
                                    Karakter)</label>
                                <input type="text" name="nik" id="nik"
                                    value="{{ old('nik', $user->nik) }}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('nik')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $user->email) }}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('email')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="jabatan"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                                <input type="text" name="jabatan" id="jabatan"
                                    value="{{ old('jabatan', $user->jabatan) }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('jabatan')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <select name="role" id="role" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                    @if (isset($roles))
                                        {{-- Pastikan $roles dikirim dari controller --}}
                                        @foreach ($roles as $roleValue)
                                            <option value="{{ $roleValue }}"
                                                {{ old('role', $user->role) == $roleValue ? 'selected' : '' }}>
                                                {{ ucfirst($roleValue) }}
                                            </option>
                                        @endforeach
                                    @else
                                        {{-- Fallback jika $roles tidak ada --}}
                                        <option value="employee"
                                            {{ old('role', $user->role) == 'employee' ? 'selected' : '' }}>Employee
                                        </option>
                                        <option value="admin"
                                            {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                            Admin</option>
                                    @endif
                                </select>
                                @error('role')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div>
                                <label for="jadwal_kerja_mulai"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jadwal Mulai</label>
                                <input type="time" name="jadwal_kerja_mulai" id="jadwal_kerja_mulai"
                                    value="{{ old('jadwal_kerja_mulai', $user->jadwal_kerja_mulai ? \Carbon\Carbon::parse($user->jadwal_kerja_mulai)->format('H:i') : '') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('jadwal_kerja_mulai')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="jadwal_kerja_selesai"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jadwal Selesai</label>
                                <input type="time" name="jadwal_kerja_selesai" id="jadwal_kerja_selesai"
                                    value="{{ old('jadwal_kerja_selesai', $user->jadwal_kerja_selesai ? \Carbon\Carbon::parse($user->jadwal_kerja_selesai)->format('H:i') : '') }}"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('jadwal_kerja_selesai')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div> --}}

                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password
                                    Baru
                                    (Kosongkan jika tidak ingin diubah)</label>
                                <input type="password" name="password" id="password"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                                @error('password')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password
                                    Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                            </div>

                            <div class="mt-8 border-t pt-6">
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
                                                    <label for="shift-edit-{{ $shift->id }}"
                                                        class="flex items-center space-x-3 p-2 border rounded-md hover:bg-gray-50 cursor-pointer">
                                                        <input type="checkbox" name="shifts[]"
                                                            id="shift-edit-{{ $shift->id }}"
                                                            value="{{ $shift->id }}"
                                                            class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                            {{-- Logika untuk menandai checkbox yang sudah dimiliki user --}}
                                                            {{ in_array($shift->id, $userShiftIds) ? 'checked' : '' }}>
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

                        </div>
                        <div class="mt-6 text-right space-x-3">
                            <a href="{{ route('admin.karyawan') }}"
                                class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded">Batal</a>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">Simpan
                                Pengguna</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
