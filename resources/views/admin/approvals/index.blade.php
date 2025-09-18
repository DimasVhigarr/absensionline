<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>Persetujuan Absensi</title>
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
            <div class="max-w-7xl mx-auto p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Persetujuan Absensi (Sakit & Izin)</h1>

                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow-sm"
                        role="alert">
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                @endif

                <div class="mb-6">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                            <a href="{{ route('admin.approvals.index', ['status' => 'pending']) }}"
                                class="{{ $currentStatus == 'pending' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                                Pending
                                @if ($counts['pending'] > 0)
                                    <span
                                        class="bg-yellow-200 text-yellow-800 text-xs font-semibold ml-1 px-2.5 py-0.5 rounded-full">{{ $counts['pending'] }}</span>
                                @endif
                            </a>
                            <a href="{{ route('admin.approvals.index', ['status' => 'approved']) }}"
                                class="{{ $currentStatus == 'approved' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                                Approved
                                @if ($counts['approved'] > 0)
                                    <span
                                        class="bg-green-200 text-green-800 text-xs font-semibold ml-1 px-2.5 py-0.5 rounded-full">{{ $counts['approved'] }}</span>
                                @endif
                            </a>
                            <a href="{{ route('admin.approvals.index', ['status' => 'rejected']) }}"
                                class="{{ $currentStatus == 'rejected' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                                Rejected
                                @if ($counts['rejected'] > 0)
                                    <span
                                        class="bg-red-200 text-red-800 text-xs font-semibold ml-1 px-2.5 py-0.5 rounded-full">{{ $counts['rejected'] }}</span>
                                @endif
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($attendances as $item)
                        <article
                            class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex flex-col md:flex-row gap-4">
                            <div class="flex-shrink-0 flex items-center gap-3">
                                @php
                                    $avatarUrl =
                                        'https://ui-avatars.com/api/?name=' .
                                        urlencode($item->user->name ?? 'U') .
                                        '&background=random&color=fff&size=48&rounded=true';
                                @endphp
                                <img src="{{ $item->user->avatar_url ?? $avatarUrl }}" alt="Avatar"
                                    class="h-12 w-12 rounded-full">
                                <div>
                                    <p class="font-bold text-gray-800">
                                        {{ $item->user->name ?? 'Nama Tidak Ditemukan' }}</p>
                                    <p class="text-xs text-gray-500">NIK: {{ $item->user->nik ?? '-' }}</p>
                                </div>
                            </div>

                            <div
                                class="flex-grow border-t md:border-t-0 md:border-l border-gray-200 pt-4 md:pt-0 md:pl-4 space-y-1">
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-calendar-alt fa-fw mr-1"></i> Tanggal: <span
                                        class="font-semibold">{{ \Carbon\Carbon::parse($item->date)->isoFormat('dddd, D MMMM Y') }}</span>
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-clock fa-fw mr-1"></i> Waktu Pengajuan: <span
                                        class="font-semibold">{{ $item->created_at->format('H:i') }} WIB</span>
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle fa-fw mr-1"></i> Jenis:
                                    <span
                                        class="font-bold {{ $item->status === 'sakit' ? 'text-blue-600' : 'text-orange-500' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </p>
                                @if ($item->rejection_reason)
                                    <p class="text-sm text-red-600">
                                        <i class="fas fa-times-circle fa-fw mr-1"></i> Alasan Ditolak: <span
                                            class="font-semibold">{{ $item->rejection_reason }}</span>
                                    </p>
                                @endif
                            </div>

                            @if ($currentStatus == 'pending')
                                <div
                                    class="flex-shrink-0 flex items-center justify-end gap-2 pt-4 md:pt-0 border-t md:border-none">
                                    <form action="{{ route('admin.approvals.update', $item->id) }}" method="POST"
                                        class="contents">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" name="action" value="approve" title="Setujui"
                                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-md text-sm transition-colors shadow-sm"
                                            onclick="return confirm('Anda yakin ingin menyetujui pengajuan ini?')">
                                            <i class="fas fa-check mr-1"></i> Approve
                                        </button>
                                    </form>
                                    <button type="button" title="Tolak"
                                        onclick="showRejectModal({{ $item->id }})"
                                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md text-sm transition-colors shadow-sm">
                                        <i class="fas fa-times mr-1"></i> Reject
                                    </button>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div
                            class="text-center text-gray-500 py-16 bg-white rounded-lg shadow-sm border border-gray-200">
                            <i class="fas fa-folder-open fa-3x mb-4"></i>
                            <p class="text-lg font-semibold">Tidak Ada Data</p>
                            <p class="text-sm">Tidak ada pengajuan dengan status '{{ ucfirst($currentStatus) }}' saat
                                ini.</p>
                        </div>
                    @endforelse
                </div>

                @if ($attendances->hasPages())
                    <div class="mt-6">
                        {{ $attendances->links() }}
                    </div>
                @endif
            </div>

            <div id="rejectModal"
                class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4">
                <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4">Tolak Pengajuan</h2>
                    <form id="rejectForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="action" value="reject">
                        {{-- <label for="rejection_reason" class="block mb-2 text-sm font-medium text-gray-700">Alasan
                            Penolakan (Opsional):</label>
                        <textarea name="rejection_reason" id="rejection_reason" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea> --}}
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" onclick="closeRejectModal()"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-md text-sm">Batal</button>
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-md text-sm">Tolak
                                Pengajuan</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function showRejectModal(id) {
                    const form = document.getElementById('rejectForm');
                    // Pastikan URL absolut untuk menghindari masalah path
                    form.action = `{{ url('admin/approvals') }}/${id}`;
                    document.getElementById('rejectModal').classList.remove('hidden');
                }

                function closeRejectModal() {
                    document.getElementById('rejectModal').classList.add('hidden');
                }
            </script>
        </main>
    </div>
</body>

</html>
