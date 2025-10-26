<x-app-layout>
    <div class="p-8 bg-gray-900 min-h-screen">
        
        <!-- Header -->
        <div class="p-6 rounded-xl border-2 border-indigo-500/20 bg-gray-800/80 shadow-xl mb-8 backdrop-blur-md flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-500/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-user-tie text-indigo-300 text-xl"></i>
            </div>
            <div>
                <h1 class="text-white text-3xl font-bold tracking-tight">Halo, {{ Auth::user()->name }}</h1>
                <p class="text-gray-400 text-sm mt-1">Kelola peminjaman buku dengan mudah</p>
            </div>
        </div>

        <!-- Tombol Kembali ke Dashboard Admin -->
        <div class="mb-8 flex justify-end">
            <a href="{{ route('seller.index') }}" 
               class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold shadow-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500/50 transition-all duration-200 transform hover:scale-[1.02] w-full sm:w-auto">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="hidden sm:inline">Dashboard Admin</span>
                <span class="sm:hidden">Kembali</span>
            </a>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="rounded-xl shadow-2xl border border-gray-700/30 overflow-hidden bg-gray-800/80">
            <div class="px-6 py-4 bg-gray-700/50 border-b border-gray-600/30">
                <h3 class="text-white font-semibold text-lg flex items-center gap-2">
                    <i class="fa-solid fa-table-list text-indigo-400"></i>
                    Daftar Peminjaman
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-700/70">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-hashtag text-indigo-400 mr-2"></i>No
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-user text-blue-400 mr-2"></i>Siswa
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-book-open text-amber-400 mr-2"></i>Buku
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-archive text-green-400 mr-2"></i>Jumlah
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-calendar-days text-purple-400 mr-2"></i>Tgl Pinjam
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-calendar-check text-teal-400 mr-2"></i>Tgl Kembali
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-circle-info text-yellow-400 mr-2"></i>Status
                            </th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-200">
                                <i class="fa-solid fa-cogs text-gray-400"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700/30">
                        @forelse ($orders ?? [] as $order)
                            <tr class="hover:bg-gray-700/50 transition-colors duration-150">
                                <td class="px-6 py-4 font-medium text-gray-300">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-medium text-gray-200 truncate max-w-xs">{{ $order->user->name }}</td>
                                <td class="px-6 py-4 font-medium text-gray-200 truncate max-w-xs">{{ $order->buku->nama }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100/10 text-green-300 ring-1 ring-green-500/20">
                                        {{ $order->jumlah }}
                                        <i class="fa-solid fa-check ml-1"></i>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-300">{{ $order->tanggal_pinjam }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $order->tanggal_kembali ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                                        {{ $order->status === 'diproses' ? 'bg-yellow-100/10 text-yellow-300 ring-1 ring-yellow-500/20' : ($order->status === 'dipinjam' ? 'bg-green-100/10 text-green-300 ring-1 ring-green-500/20' : 'bg-red-100/10 text-red-300 ring-1 ring-red-500/20') }}">
                                        <i class="fa-solid {{ $order->status === 'diproses' ? 'fa-clock' : ($order->status === 'dipinjam' ? 'fa-circle-check' : 'fa-circle-xmark') }} text-xs"></i>
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col sm:flex-row justify-center items-center gap-2">
                                        @if($order->status === 'diproses')
                                            <form action="{{ route('seller.orders.approve', $order->id) }}" method="POST" class="w-full sm:w-auto">
                                                @csrf
                                                <button type="submit" 
                                                        class="flex items-center justify-center gap-1.5 px-3 py-2 text-xs rounded-lg bg-green-600/80 hover:bg-green-600 text-white font-medium shadow-sm hover:shadow-md transition-all duration-200 w-full sm:w-auto"
                                                        title="Setujui Peminjaman">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                    <span class="hidden sm:inline">Approve</span>
                                                </button>
                                            </form>
                                            <form action="{{ route('seller.orders.decline', $order->id) }}" method="POST" class="w-full sm:w-auto">
                                                @csrf
                                                <button type="submit" 
                                                        class="flex items-center justify-center gap-1.5 px-3 py-2 text-xs rounded-lg bg-red-600/80 hover:bg-red-600 text-white font-medium shadow-sm hover:shadow-md transition-all duration-200 w-full sm:w-auto"
                                                        title="Tolak Peminjaman">
                                                    <i class="fa-solid fa-circle-xmark"></i>
                                                    <span class="hidden sm:inline">Decline</span>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-500 italic flex items-center gap-2">
                                                <i class="fa-solid fa-minus"></i>
                                                <span class="hidden sm:inline">Tidak ada aksi</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-500">
                                        <div class="w-16 h-16 bg-gray-700/50 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-book-open text-2xl text-gray-600"></i>
                                        </div>
                                        <h3 class="text-lg font-medium text-gray-400">Belum ada peminjaman</h3>
                                        <p class="text-sm text-gray-500">Cek kembali nanti atau kembali ke dashboard</p>
                                        <a href="{{ route('seller.index') }}" 
                                           class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition-colors">
                                            <i class="fa-solid fa-arrow-left"></i>
                                            Kembali ke Dashboard
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination (jika ada) -->
            @if (isset($orders) && method_exists($orders, 'links'))
                <div class="px-6 py-4 bg-gray-700/50 border-t border-gray-600/30">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-400">
                            Menampilkan {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} peminjaman
                        </div>
                        {{ $orders->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Notifikasi sukses dari session
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1800,
                background: '#111827',
                color: '#fff',
                iconColor: '#10b981'
            });
        @endif

        // Konfirmasi sebelum Approve atau Decline
        const forms = document.querySelectorAll('form[action*="approve"], form[action*="decline"]');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const isApprove = this.action.includes('approve');

                Swal.fire({
                    title: isApprove ? 'Setujui Peminjaman?' : 'Tolak Peminjaman?',
                    text: isApprove ? 'Buku akan berkurang dari stok.' : 'Peminjaman akan dibatalkan.',
                    icon: isApprove ? 'question' : 'warning',
                    showCancelButton: true,
                    confirmButtonText: isApprove ? 'Ya, Approve!' : 'Ya, Tolak!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    background: '#111827',
                    color: '#fff',
                    confirmButtonColor: isApprove ? '#10b981' : '#ef4444',
                    cancelButtonColor: '#6b7280'
                }).then((result) => {
                    if(result.isConfirmed){
                        Swal.fire({
                            title: 'Memproses...',
                            html: '<div class="loader mx-auto"></div>',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            background: '#111827',
                            color: '#fff',
                            didOpen: () => {
                                setTimeout(() => form.submit(), 600);
                            }
                        });
                    }
                });
            });
        });
    });
    </script>

    <style>
    .loader {
        border: 3px solid #4b5563;
        border-top: 3px solid #3b82f6;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        animation: spin 0.8s linear infinite;
        margin-top: 12px;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
    @endpush
</x-app-layout>