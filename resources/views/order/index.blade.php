<x-app-layout>
    <div class="p-8 bg-gradient-to-r from-indigo-900 via-blue-900 to-purple-900 min-h-screen">

        <!-- Header -->
        <div class="p-6 rounded-xl border border-indigo-500/40 bg-indigo-800/60 shadow-lg mb-6 backdrop-blur-sm flex items-center gap-3">
            <i class="fa-solid fa-user-tie text-white text-2xl"></i>
            <h1 class="text-white text-2xl font-bold tracking-wide">Halo, {{ Auth::user()->name }}</h1>
        </div>

        <!-- Tombol Kembali ke Dashboard Admin -->
        <div class="mb-6 flex justify-end">
            <a href="{{ route('seller.index') }}" 
               class="flex items-center gap-2 px-5 py-3 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-700 text-white font-semibold shadow-md hover:from-indigo-500 hover:to-purple-600 transition duration-300">
                <i class="fa-solid fa-arrow-left"></i> Dashboard Admin
            </a>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="overflow-x-auto rounded-xl shadow-2xl border border-gray-700/40">
            <table class="w-full text-sm text-left text-gray-300 bg-gray-900/95 rounded-xl overflow-hidden">
                <thead class="text-xs uppercase bg-gradient-to-r from-indigo-700 to-purple-700 text-white">
                    <tr>
                        <th class="px-6 py-4"><i class="fa-solid fa-hashtag"></i></th>
                        <th class="px-6 py-4"><i class="fa-solid fa-user"></i> Siswa</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-book"></i> Buku</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-box"></i> Jumlah</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-calendar-days"></i> Tanggal Pinjam</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-calendar-days"></i> Tanggal Kembali</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-toggle-on"></i> Status</th>
                        <th class="px-6 py-4 text-center"><i class="fa-solid fa-gears"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders ?? [] as $order)
                        <tr class="border-b border-gray-700/50 hover:bg-gray-800/70 transition">
                            <td class="px-6 py-4 font-medium text-gray-200">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">{{ $order->user->name }}</td>
                            <td class="px-6 py-4">{{ $order->buku->nama }}</td>
                            <td class="px-6 py-4">{{ $order->jumlah }}</td>
                            <td class="px-6 py-4">{{ $order->tanggal_pinjam }}</td>
                            <td class="px-6 py-4">{{ $order->tanggal_kembali }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1 w-fit
                                    {{ $order->status === 'diproses' ? 'bg-yellow-600/80 text-yellow-100' : ($order->status === 'dipinjam' ? 'bg-green-600/80 text-green-100' : 'bg-red-600/80 text-red-100') }}">
                                    <i class="fa-solid {{ $order->status === 'diproses' ? 'fa-clock' : ($order->status === 'dipinjam' ? 'fa-circle-check' : 'fa-circle-xmark') }}"></i>
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 flex flex-col sm:flex-row justify-center items-center gap-2">
                                @if($order->status === 'diproses')
                                    <form action="{{ route('seller.orders.approve', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="flex items-center gap-1 px-3 py-1 text-xs rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold transition">
                                            <i class="fa-solid fa-circle-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('seller.orders.decline', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="flex items-center gap-1 px-3 py-1 text-xs rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                                            <i class="fa-solid fa-circle-xmark"></i> Decline
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-300 italic">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-6 text-center text-gray-500 italic">
                                <i class="fa-solid fa-book-open mr-1"></i> Belum ada peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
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
            background: '#1e1b4b',
            color: '#fff',
            iconColor: '#4ade80'
        });
    @endif

    // Konfirmasi sebelum Approve atau Decline dengan loader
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
                confirmButtonText: isApprove ? 'Ya, Approve!' : 'Ya, Decline!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: '#1e1b4b',
                color: '#fff',
                confirmButtonColor: isApprove ? '#16a34a' : '#dc2626',
                cancelButtonColor: '#64748b'
            }).then((result) => {
                if(result.isConfirmed){
                    Swal.fire({
                        title: 'Memproses...',
                        html: '<div class="loader mx-auto"></div>',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        background: '#1e1b4b',
                        color: '#fff',
                        didOpen: () => {
                            const loader = document.createElement('div');
                            loader.classList.add('loader');
                            document.querySelector('.swal2-html-container').appendChild(loader);
                            setTimeout(() => form.submit(), 800); // delay 0.8 detik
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
    border: 3px solid #4c1d95;
    border-top: 3px solid #a78bfa;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    animation: spin 0.9s linear infinite;
    margin-top: 10px;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endpush
