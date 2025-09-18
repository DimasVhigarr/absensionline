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

        /* Sembunyikan modal secara default */
        .modal {
            transition: opacity 0.25s ease;
        }

        body.modal-active {
            overflow-x: hidden;
            overflow-y: hidden;
            /* Mencegah scroll halaman di belakang modal */
        }
    </style>
</head>

<body class="bg-gray-200">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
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
            {{-- HEADER HALAMAN --}}
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-gray-500 font-semibold text-sm">Kelola Shift untuk:</h1>
                    <h2 class="text-gray-800 font-bold text-2xl">{{ $location->name }}</h2>
                </div>
                <div>
                    <a href="{{ route('admin.locations.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md mr-2">
                        &larr; Kembali ke Lokasi
                    </a>
                    {{-- TOMBOL INI SEKARANG AKAN MEMBUKA MODAL --}}
                    <button id="open-create-modal-btn"
                        class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md">
                        <i class="fas fa-plus mr-2"></i>Tambah Shift Baru
                    </button>
                </div>
            </div>

            {{-- PESAN SUKSES --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- MENAMPILKAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <strong class="font-bold">Oops! Terjadi kesalahan validasi.</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TABEL SHIFT --}}
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr
                            class="text-left text-xs font-semibold tracking-wider text-gray-500 uppercase border-b bg-gray-50">
                            <th class="px-6 py-3">Nama Shift</th>
                            <th class="px-6 py-3">Jam Masuk</th>
                            <th class="px-6 py-3">Jam Pulang</th>
                            <th class="px-6 py-3">Lewat Tengah Malam</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse($shifts as $shift)
                            <tr class="text-gray-700">
                                <td class="px-6 py-4">{{ $shift->name }}</td>
                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}
                                </td>
                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</td>
                                <td class="px-6 py-4">
                                    @if ($shift->is_overnight)
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Ya</span>
                                    @else
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Tidak</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-medium">
                                    {{-- TOMBOL EDIT INI JUGA AKAN MEMBUKA MODAL --}}
                                    <button class="open-edit-modal-btn text-indigo-600 hover:text-indigo-900"
                                        data-id="{{ $shift->id }}" data-name="{{ $shift->name }}"
                                        data-start_time="{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}"
                                        data-end_time="{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}"
                                        data-is_overnight="{{ $shift->is_overnight }}"
                                        data-update_url="{{ route('admin.shifts.update', $shift) }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.shifts.destroy', $shift) }}" method="POST"
                                        class="inline-block ml-2"
                                        onsubmit="return confirm('Yakin ingin menghapus shift ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada shift yang ditambahkan untuk
                                    lokasi ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="create-shift-modal" class="modal fixed w-full h-full top-0 left-0 flex items-center justify-center hidden">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>

        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded shadow-lg z-50 overflow-y-auto">
            <div class="modal-content py-4 text-left px-6">
                <div class="flex justify-between items-center pb-3">
                    <p class="text-2xl font-bold">Tambah Shift Baru</p>
                    <button class="modal-close cursor-pointer z-50">
                        <svg class="fill-current text-black" xmlns="http://www.w3.org/2000/svg" width="18"
                            height="18" viewBox="0 0 18 18">
                            <path
                                d="M14.53 4.53l-1.06-1.06L9 7.94 4.53 3.47 3.47 4.53 7.94 9l-4.47 4.47 1.06 1.06L9 10.06l4.47 4.47 1.06-1.06L10.06 9z">
                            </path>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.locations.shifts.store', $location) }}" method="POST">
                    @csrf
                    {{-- Input ini untuk membantu membuka kembali modal yg benar jika validasi gagal --}}
                    <input type="hidden" name="_form_type" value="create">

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Shift</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
                            placeholder="Contoh: Pagi, Siang, Jam Kantor">
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-gray-700">Jam Masuk</label>
                            <input type="time" name="start_time" value="{{ old('start_time') }}" required
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                        </div>
                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700">Jam Pulang</label>
                            <input type="time" name="end_time" value="{{ old('end_time') }}" required
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                        </div>
                    </div>
                    <div class="flex items-start mb-6">
                        <div class="flex items-center h-5">
                            <input name="is_overnight" type="checkbox" value="1"
                                @if (old('is_overnight')) checked @endif
                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label class="font-medium text-gray-700">Shift Lewat Tengah Malam</label>
                        </div>
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="button"
                            class="modal-close bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded mr-2">Batal</button>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div id="edit-shift-modal" class="modal fixed w-full h-full top-0 left-0 flex items-center justify-center hidden">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>

        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded shadow-lg z-50 overflow-y-auto">
            <div class="modal-content py-4 text-left px-6">
                <div class="flex justify-between items-center pb-3">
                    <p class="text-2xl font-bold">Edit Shift</p>
                    <button class="modal-close cursor-pointer z-50">
                        <svg class="fill-current text-black" xmlns="http://www.w3.org/2000/svg" width="18"
                            height="18" viewBox="0 0 18 18">
                            <path
                                d="M14.53 4.53l-1.06-1.06L9 7.94 4.53 3.47 3.47 4.53 7.94 9l-4.47 4.47 1.06 1.06L9 10.06l4.47 4.47 1.06-1.06L10.06 9z">
                            </path>
                        </svg>
                    </button>
                </div>

                {{-- Action URL akan diisi oleh JavaScript --}}
                <form id="edit-shift-form" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_type" value="edit">

                    <div class="mb-4">
                        <label for="edit_name" class="block text-sm font-medium text-gray-700">Nama Shift</label>
                        <input type="text" name="name" id="edit_name" required
                            class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="edit_start_time" class="block text-sm font-medium text-gray-700">Jam
                                Masuk</label>
                            <input type="time" name="start_time" id="edit_start_time" required
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                        </div>
                        <div>
                            <label for="edit_end_time" class="block text-sm font-medium text-gray-700">Jam
                                Pulang</label>
                            <input type="time" name="end_time" id="edit_end_time" required
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                        </div>
                    </div>
                    <div class="flex items-start mb-6">
                        <div class="flex items-center h-5">
                            <input name="is_overnight" id="edit_is_overnight" type="checkbox" value="1"
                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="edit_is_overnight" class="font-medium text-gray-700">Shift Lewat Tengah
                                Malam</label>
                        </div>
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="button"
                            class="modal-close bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded mr-2">Batal</button>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const createModal = document.getElementById('create-shift-modal');
            const editModal = document.getElementById('edit-shift-modal');

            // --- Logika Buka/Tutup Modal ---
            const openCreateModalBtn = document.getElementById('open-create-modal-btn');
            openCreateModalBtn.addEventListener('click', () => openModal(createModal));

            const openEditModalBtns = document.querySelectorAll('.open-edit-modal-btn');
            openEditModalBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Ambil data dari atribut data-*
                    const shiftData = this.dataset;

                    // Isi form di dalam modal edit
                    const editForm = document.getElementById('edit-shift-form');
                    editForm.action = shiftData.update_url;
                    editForm.querySelector('#edit_name').value = shiftData.name;
                    editForm.querySelector('#edit_start_time').value = shiftData.start_time;
                    editForm.querySelector('#edit_end_time').value = shiftData.end_time;
                    editForm.querySelector('#edit_is_overnight').checked = (shiftData
                        .is_overnight == '1');

                    openModal(editModal);
                });
            });

            // Event listener untuk semua tombol close
            document.querySelectorAll('.modal-close').forEach(btn => {
                btn.addEventListener('click', () => {
                    closeModal(createModal);
                    closeModal(editModal);
                });
            });

            // Event listener untuk background overlay
            document.querySelectorAll('.modal-overlay').forEach(overlay => {
                overlay.addEventListener('click', () => {
                    closeModal(createModal);
                    closeModal(editModal);
                });
            });

            function openModal(modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('modal-active');
            }

            function closeModal(modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('modal-active');
            }

            // Otomatis buka modal jika ada error validasi
            @if ($errors->any())
                @if (old('_form_type') === 'create')
                    openModal(createModal);
                @elseif (old('_form_t ype') === 'edit')
                    // Untuk error edit, membuka modal kosong adalah pendekatan paling sederhana.
                    // Anda bisa membuatnya lebih canggih dengan menyimpan ID shift yang error
                    // dan memicu klik pada tombol edit yang sesuai.
                    // Untuk sekarang, kita akan notifikasi user untuk mencoba lagi.
                    alert('Terjadi kesalahan validasi saat mengupdate. Silakan klik Edit lagi untuk mencoba.');
                @endif
            @endif
        });
    </script>

</body>

</html>
