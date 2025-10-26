<x-app-layout>
    <div class="p-8 bg-gray-900 min-h-screen">
        
        <!-- Header -->
        <div class="p-6 rounded-xl border-2 border-indigo-500/20 bg-gray-800/80 shadow-xl mb-8 backdrop-blur-md flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-500/20 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-user-tie text-indigo-300 text-xl"></i>
            </div>
            <div>
                <h1 class="text-white text-3xl font-bold tracking-tight">Halo, {{ Auth::user()->name }}</h1>
                <p class="text-gray-400 text-sm mt-1">Selamat datang kembali di dashboard penjual</p>
            </div>
        </div>

        <!-- Section Kelola Buku & Peminjaman -->
        <div class="p-6 rounded-xl bg-gray-800/80 shadow-lg mb-8 border border-gray-700/30 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-500/10 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-book text-indigo-400 text-lg"></i>
                </div>
                <div>
                    <h2 class="text-white font-bold text-xl mb-1">Kelola Koleksi Buku</h2>
                    <p class="text-gray-400 text-sm">Tambah, edit, dan kelola buku serta peminjaman Anda</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <!-- Tombol Tambah Buku -->
                <a href="{{ route('seller.buku.create') }}" 
                   class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold shadow-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500/50 transition-all duration-200 transform hover:scale-[1.02] w-full sm:w-auto">
                    <i class="fa-solid fa-circle-plus"></i> 
                    <span class="hidden sm:inline">Tambah Buku</span>
                    <span class="sm:hidden">Tambah</span>
                </a>

                <!-- Tombol Kelola Peminjaman -->
                <a href="{{ route('seller.orders.index') }}" 
                   class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-emerald-600 text-white font-semibold shadow-lg hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500/50 transition-all duration-200 transform hover:scale-[1.02] w-full sm:w-auto">
                    <i class="fa-solid fa-list-check"></i>
                    <span class="hidden sm:inline">Kelola Peminjaman</span>
                    <span class="sm:hidden">Peminjaman</span>
                </a>
            </div>
        </div>

        <!-- Tabel Buku -->
        <div class="rounded-xl shadow-2xl border border-gray-700/30 overflow-hidden bg-gray-800/80">
            <div class="px-6 py-4 bg-gray-700/50 border-b border-gray-600/30">
                <h3 class="text-white font-semibold text-lg flex items-center gap-2">
                    <i class="fa-solid fa-table-list text-indigo-400"></i>
                    Daftar Buku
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
                                <i class="fa-solid fa-book-open text-amber-400 mr-2"></i>Nama Buku
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-archive text-green-400 mr-2"></i>Stok
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-circle-info text-blue-400 mr-2"></i>Status
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-200">
                                <i class="fa-solid fa-image text-purple-400 mr-2"></i>Gambar
                            </th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-200">
                                <i class="fa-solid fa-cogs text-gray-400"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700/30">
                        @forelse ($buku ?? [] as $item)
                            <tr class="hover:bg-gray-700/50 transition-colors duration-150">
                                <td class="px-6 py-4 font-medium text-gray-300">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($item->gambar)
                                            <img src="{{ asset('storage/buku-images/'.$item->gambar) }}" 
                                                 alt="{{ $item->nama }}" 
                                                 class="w-8 h-8 object-cover rounded-md shadow-sm">
                                        @endif
                                        <span class="font-medium text-gray-200 truncate max-w-xs">{{ $item->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $item->stok > 0 ? 'bg-green-100/10 text-green-300 ring-1 ring-green-500/20' : 'bg-red-100/10 text-red-300 ring-1 ring-red-500/20' }}">
                                        {{ $item->stok }}
                                        <i class="fa-solid {{ $item->stok > 0 ? 'fa-check ml-1' : 'fa-exclamation-triangle ml-1' }}"></i>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                                        {{ $item->status === 'tersedia' ? 'bg-green-100/10 text-green-300 ring-1 ring-green-500/20' : 'bg-red-100/10 text-red-300 ring-1 ring-red-500/20' }}">
                                        <i class="fa-solid {{ $item->status === 'tersedia' ? 'fa-circle-check' : 'fa-circle-xmark' }} text-xs"></i>
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->gambar)
                                        <div class="flex items-center gap-2">
                                            <img src="{{ asset('storage/buku-images/'.$item->gambar) }}" 
                                                 alt="{{ $item->nama }}" 
                                                 class="w-10 h-10 object-cover rounded-md shadow-sm border border-gray-600/30">
                                            <span class="text-xs text-gray-500">Ada</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-gray-500">
                                            <i class="fa-solid fa-image text-gray-600"></i>
                                            <span class="text-xs">Tidak ada</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col sm:flex-row justify-center items-center gap-2">
                                        <a href="{{ route('seller.buku.show', $item->id) }}" 
                                           class="flex items-center gap-1.5 px-3 py-2 text-xs rounded-lg bg-blue-600/80 hover:bg-blue-600 text-white font-medium shadow-sm hover:shadow-md transition-all duration-200 w-full sm:w-auto"
                                           title="Lihat Detail">
                                            <i class="fa-solid fa-eye"></i>
                                            <span class="hidden sm:inline">Lihat</span>
                                        </a>
                                        <a href="{{ route('seller.buku.edit', $item->id) }}" 
                                           class="flex items-center gap-1.5 px-3 py-2 text-xs rounded-lg bg-indigo-600/80 hover:bg-indigo-600 text-white font-medium shadow-sm hover:shadow-md transition-all duration-200 w-full sm:w-auto"
                                           title="Edit Buku">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            <span class="hidden sm:inline">Edit</span>
                                        </a>
                                        <form action="{{ route('seller.buku.destroy', $item->id) }}" method="POST" class="inline w-full sm:w-auto">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="return confirm('Yakin mau hapus buku "{{ $item->nama }}"?')" 
                                                    class="flex items-center justify-center gap-1.5 px-3 py-2 text-xs rounded-lg bg-red-600/80 hover:bg-red-600 text-white font-medium shadow-sm hover:shadow-md transition-all duration-200 w-full sm:w-auto"
                                                    title="Hapus Buku">
                                                <i class="fa-solid fa-trash"></i>
                                                <span class="hidden sm:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>   
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-500">
                                        <div class="w-16 h-16 bg-gray-700/50 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-book-open text-2xl text-gray-600"></i>
                                        </div>
                                        <h3 class="text-lg font-medium text-gray-400">Belum ada buku</h3>
                                        <p class="text-sm text-gray-500">Mulai dengan menambahkan buku pertama Anda</p>
                                        <a href="{{ route('seller.buku.create') }}" 
                                           class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition-colors">
                                            <i class="fa-solid fa-plus"></i>
                                            Tambah Buku Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination (jika ada) -->
            @if (isset($buku) && method_exists($buku, 'links'))
                <div class="px-6 py-4 bg-gray-700/50 border-t border-gray-600/30">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-400">
                            Menampilkan {{ $buku->firstItem() ?? 0 }} - {{ $buku->lastItem() ?? 0 }} dari {{ $buku->total() }} buku
                        </div>
                        {{ $buku->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>