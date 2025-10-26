<x-app-layout>
    <div class="p-8 bg-gradient-to-r from-indigo-900 via-blue-900 to-purple-900 min-h-screen">
        
        <!-- Header -->
        <div class="p-6 rounded-xl border border-indigo-500/40 bg-indigo-800/60 shadow-lg mb-6 backdrop-blur-sm flex items-center gap-3">
            <i class="fa-solid fa-user-tie text-white text-2xl"></i>
            <h1 class="text-white text-2xl font-bold tracking-wide">Halo, {{ Auth::user()->name }}</h1>
        </div>

        <!-- Section Kelola Buku & Peminjaman -->
        <div class="p-6 rounded-xl bg-gray-800/90 shadow-md mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-white font-extrabold text-xl mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-book text-indigo-400"></i> Kelola Buku
                </h1>
                <p class="text-indigo-300 text-sm">Tambah, edit, dan hapus buku di sini</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <!-- Tombol Tambah Buku -->
                <a href="{{ route('seller.buku.create') }}" 
                   class="flex items-center gap-2 px-5 py-3 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-700 text-white font-semibold shadow-md hover:from-indigo-500 hover:to-purple-600 transition duration-300">
                    <i class="fa-solid fa-circle-plus"></i> Tambah Buku
                </a>

                <!-- Tombol Kelola Peminjaman -->
                <a href="{{ route('seller.orders.index') }}" 
                   class="flex items-center gap-2 px-5 py-3 rounded-lg bg-gradient-to-r from-green-600 to-teal-700 text-white font-semibold shadow-md hover:from-green-500 hover:to-teal-600 transition duration-300">
                    <i class="fa-solid fa-list-check"></i> Kelola Peminjaman
                </a>
            </div>
        </div>

        <!-- Tabel Buku -->
        <div class="overflow-x-auto rounded-xl shadow-2xl border border-gray-700/40">
            <table class="w-full text-sm text-left text-gray-300 bg-gray-900/95 rounded-xl overflow-hidden">
                <thead class="text-xs uppercase bg-gradient-to-r from-indigo-700 to-purple-700 text-white">
                    <tr>
                        <th class="px-6 py-4"><i class="fa-solid fa-hashtag"></i></th>
                        <th class="px-6 py-4"><i class="fa-solid fa-book"></i> Nama</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-box"></i> Stok</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-toggle-on"></i> Status</th>
                        <th class="px-6 py-4"><i class="fa-solid fa-image"></i> Gambar</th>
                        <th class="px-6 py-4 text-center"><i class="fa-solid fa-gears"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buku ?? [] as $item)
                        <tr class="border-b border-gray-700/50 hover:bg-gray-800/70 transition">
                            <td class="px-6 py-4 font-medium text-gray-200">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">{{ $item->nama }}</td>
                            <td class="px-6 py-4">{{ $item->stok }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1 w-fit
                                    {{ $item->status === 'tersedia' ? 'bg-green-600/80 text-green-100' : 'bg-red-600/80 text-red-100' }}">
                                    <i class="fa-solid {{ $item->status === 'tersedia' ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/buku-images/'.$item->gambar) }}" 
                                    alt="{{ $item->nama }}" 
                                    class="w-16 h-16 object-cover rounded-lg shadow-md border border-gray-700/40">

                                @else
                                    <span class="text-gray-500 italic"><i class="fa-solid fa-ban"></i> Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex flex-col sm:flex-row justify-center items-center gap-2">
                                <a href="{{ route('seller.buku.show', $item->id) }}" 
                                   class="flex items-center gap-1 px-3 py-1 text-xs rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
                                    <i class="fa-solid fa-eye"></i> Show
                                </a>
                                <a href="{{ route('seller.buku.edit', $item->id) }}" 
                                   class="flex items-center gap-1 px-3 py-1 text-xs rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('seller.buku.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin mau hapus buku ini?')" 
                                            class="flex items-center gap-1 px-3 py-1 text-xs rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>   
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-gray-500 italic">
                                <i class="fa-solid fa-book-open mr-1"></i> Belum ada buku
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
