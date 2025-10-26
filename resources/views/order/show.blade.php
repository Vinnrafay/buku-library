<x-app-layout>
    <div class="p-8 bg-gray-100 dark:bg-gray-900 min-h-screen">

        <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8">

            <!-- Kiri: Gambar Buku -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
                <div class="aspect-video bg-gray-100 dark:bg-gray-700">
                    @if($buku->gambar)
                        <img src="{{ asset('storage/buku-images/'.$buku->gambar) }}" 
                             alt="{{ $buku->nama }}" 
                             class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fa-solid fa-book text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kanan: Detail Buku -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 relative">

                <!-- Status -->
                <span class="absolute top-4 right-4 text-xs font-semibold px-3 py-1 rounded-full 
                             {{ $buku->status == 'tersedia' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300' }}">
                    <i class="fa-solid fa-circle"></i> {{ ucfirst($buku->status) }}
                </span>

                <!-- Nama Buku -->
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-book text-indigo-500"></i> {{ $buku->nama }}
                </h1>

                <!-- Deskripsi -->
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-300 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-500"></i> Deskripsi
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                    {{ $buku->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.' }}
                </p>

                <!-- Info Tambahan -->
                <div class="text-sm text-gray-700 dark:text-gray-300 mb-6 space-y-1">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-indigo-500"></i>
                        <span class="font-semibold">Kategori:</span> {{ ucfirst($buku->kategori ?? '-') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-pen-nib text-green-500"></i>
                        <span class="font-semibold">Penulis:</span> {{ $buku->penulis ?? '-' }}
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-building-columns text-yellow-500"></i>
                        <span class="font-semibold">Penerbit:</span> {{ $buku->penerbit ?? '-' }}
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-calendar text-purple-500"></i>
                        <span class="font-semibold">Tahun Terbit:</span> {{ $buku->tahun_terbit ?? '-' }}
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-box text-blue-500"></i>
                        <span class="font-semibold">Stok:</span> {{ $buku->stok ?? 0 }}
                    </div>
                </div>

                <!-- Tombol Pinjam -->
                <a href="{{ route('order.create', $buku->id) }}" 
                   class="block w-full py-3 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 
                          hover:opacity-90 text-white font-semibold shadow-lg text-center transition items-center justify-center gap-2">
                    <i class="fa-solid fa-book-open-reader"></i> Pinjam Buku Ini
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
