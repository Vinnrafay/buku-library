<x-app-layout>
    <div class="p-8 bg-gray-100 dark:bg-gray-900 min-h-screen flex justify-center">
        <div class="w-full max-w-2xl p-6 rounded-lg bg-white dark:bg-gray-800 shadow-lg border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100">
            
            <!-- Judul -->
            <h1 class="font-bold text-2xl mb-6 text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-book-open text-indigo-600"></i>
                Detail Buku
            </h1>

            <!-- Gambar -->
            @if($buku->gambar)
                <img src="{{ asset('storage/buku-images/'.$buku->gambar) }}" 
                     alt="{{ $buku->nama }}" 
                     class="w-full h-64 object-cover rounded-lg mb-6 shadow-md">
            @else
                <div class="w-full h-64 flex items-center justify-center rounded-lg bg-gray-200 dark:bg-gray-700 mb-6">
                    <i class="fa-solid fa-image text-5xl text-gray-400"></i>
                </div>
            @endif

            <!-- Info Buku -->
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-book text-indigo-500"></i>
                    <span class="font-semibold">Nama Buku:</span>
                </div>
                <p class="ml-6">{{ $buku->nama }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-indigo-500"></i>
                    <span class="font-semibold">Kategori:</span>
                </div>
                <p class="ml-6">{{ ucfirst($buku->kategori) ?? '-' }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-user text-indigo-500"></i>
                    <span class="font-semibold">Penulis:</span>
                </div>
                <p class="ml-6">{{ $buku->penulis ?? '-' }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-building text-indigo-500"></i>
                    <span class="font-semibold">Penerbit:</span>
                </div>
                <p class="ml-6">{{ $buku->penerbit ?? '-' }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-calendar text-indigo-500"></i>
                    <span class="font-semibold">Tahun Terbit:</span>
                </div>
                <p class="ml-6">{{ $buku->tahun_terbit ?? '-' }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-box text-yellow-500"></i>
                    <span class="font-semibold">Stok:</span>
                </div>
                <p class="ml-6">{{ number_format($buku->stok, 0, ',', '.') }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-toggle-on text-purple-500"></i>
                    <span class="font-semibold">Status:</span>
                </div>
                <span class="ml-6 px-3 py-1 rounded-full text-xs font-semibold
                    {{ $buku->status === 'tersedia' ? 'bg-green-600 text-green-100' : 'bg-red-600 text-red-100' }}">
                    {{ ucfirst($buku->status) }}
                </span>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-align-left text-blue-400"></i>
                    <span class="font-semibold">Deskripsi:</span>
                </div>
                <p class="ml-6 text-gray-700 dark:text-gray-300">{{ $buku->deskripsi }}</p>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-clock text-gray-500"></i>
                    <span class="font-semibold">Terakhir diperbarui:</span>
                </div>
                <p class="ml-6 text-sm text-gray-500 dark:text-gray-400">{{ $buku->updated_at->format('d M Y, H:i') }}</p>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('seller.buku.index') }}" class="flex items-center gap-2 bg-gray-500 hover:bg-gray-600 px-5 py-2 rounded-lg text-white font-semibold transition">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('seller.buku.edit', $buku->id) }}" class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 px-5 py-2 rounded-lg text-white font-semibold transition">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <form action="{{ route('seller.buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 px-5 py-2 rounded-lg text-white font-semibold transition">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
