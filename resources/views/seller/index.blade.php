<x-app-layout>
    <div class="p-8 bg-gradient-to-r from-indigo-900 via-blue-900 to-purple-900 min-h-screen">
        
        <div class="p-6 rounded-xl border-2 border-dashed border-indigo-400 bg-indigo-800 shadow-lg mb-6">
            <h1 class="text-white text-2xl font-semibold">Halo, {{ Auth::user()->name }}</h1>
        </div>

        <div class="p-6 rounded-xl bg-gray-800 shadow-md mb-6">
            <div class="flex flex-row justify-between items-center">
                <div>
                    <h1 class="text-white font-extrabold text-xl mb-1">Kelola Produk</h1>
                    <p class="text-indigo-300 text-sm">Klik button di samping untuk menambahkan produk</p>
                </div>
                <a href="seller/produk/create" 
                   class="p-3 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-700 text-white font-semibold shadow-md hover:from-indigo-500 hover:to-purple-600 transition duration-300">
                    Tambah Produk
                </a>
            </div>
        </div>

        <!-- tabel produk -->
        <div class="overflow-x-auto rounded-lg shadow-lg">
            <table class="w-full text-sm text-left text-gray-300 bg-gray-900">
                <thead class="text-xs uppercase bg-gradient-to-r from-indigo-700 to-purple-700 text-white">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                            <td class="px-6 py-4 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">{{ $item->nama }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ $item->stok }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $item->status === 'aktif' ? 'bg-green-600 text-green-100' : 'bg-red-600 text-red-100' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/produk-images/'.$item->gambar) }}" 
                                         alt="{{ $item->nama }}" class="w-20 h-20 object-cover rounded-lg shadow-md">
                                @else
                                    <span class="text-gray-500 italic">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 space-x-3">
                                <a href="{{ route('seller.produk.edit', $item->id) }}" 
                                   class="text-indigo-400 hover:text-indigo-600 font-semibold transition">Edit</a>
                                <form action="{{ route('seller.produk.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin mau hapus produk ini?')" 
                                            class="text-red-400 hover:text-red-600 font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-gray-500 italic">
                                Belum ada produk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
