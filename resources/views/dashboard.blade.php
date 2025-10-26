<x-app-layout>
    <div class="p-8 bg-gray-100 dark:bg-gray-900 min-h-screen">
        
        <!-- Header -->
        <h1 class="text-3xl font-extrabold mb-10 text-gray-900 dark:text-white flex items-center gap-3">
            <i class="fa-solid fa-book-open text-indigo-600 dark:text-indigo-400"></i>
            Selamat Datang, {{ Auth::user()->name }}
        </h1>

        <!-- Daftar Buku -->
        <div class="grid md:grid-cols-5 sm:grid-cols-3 grid-cols-2 gap-6">
            @forelse ($buku as $item)
                @if($item->stok > 0) {{-- hanya tampilkan buku yang stok > 0 --}}
                <div class="group relative rounded-xl bg-white dark:bg-gray-800 shadow-md border border-gray-200 dark:border-gray-700 
                            hover:shadow-xl hover:-translate-y-1 transform transition duration-300 ease-in-out">
                    
                    <!-- Gambar Buku -->
<div class="overflow-hidden rounded-t-xl bg-gray-100 dark:bg-gray-700 relative flex justify-center items-center">
    @if($item->gambar)
        <img src="{{ asset('storage/buku-images/'.$item->gambar) }}" 
             alt="{{ $item->nama }}" 
             class="max-h-48 w-auto object-contain transition duration-500">
    @else
        <div class="w-full h-full flex items-center justify-center">
            <i class="fa-solid fa-book text-4xl text-gray-400"></i>
        </div>
    @endif

    <!-- Badge Status & Stok di pojok atas -->
    <span class="absolute top-2 left-2 text-xs font-semibold px-2 py-1 rounded-full 
                 {{ $item->stok > 0 ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300' }} shadow">
        <i class="fa-solid fa-circle"></i> 
        {{ $item->stok > 0 ? 'Tersedia – '.$item->stok.' buku' : 'Habis' }}
    </span>
</div>


                    <!-- Info Buku -->
                    <div class="p-3">
                        <h2 class="font-semibold text-base text-gray-900 dark:text-white mb-1 line-clamp-1 flex items-center gap-1">
                            <i class="fa-solid fa-book text-indigo-500"></i> {{ $item->nama }}
                        </h2>

                        <!-- Badge Kategori -->
                        @php
                            $kategoriColor = match($item->kategori) {
                                'fiksi' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                'non-fiksi' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                            };
                        @endphp
                        <span class="inline-block mb-2 px-2 py-1 text-xs font-semibold rounded-full {{ $kategoriColor }}">
                            {{ ucfirst($item->kategori) ?? '-' }}
                        </span>

                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-4 line-clamp-2 leading-relaxed">
                            {{ Str::limit($item->deskripsi, 60, '...') }}
                        </p>

                        <!-- Tombol ke form peminjaman -->
                        <a href="{{ route('order.create', $item->id) }}" 
                           class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-indigo-500 to-purple-600 
                                  hover:opacity-90 text-white py-2 rounded-lg font-semibold shadow-md transition">
                            <i class="fa-solid fa-book-reader"></i> Pinjam Buku
                        </a>
                    </div>
                </div>
                @endif
            @empty
                <p class="col-span-3 text-center text-gray-500 dark:text-gray-400 italic text-lg">
                    <i class="fa-solid fa-book-open-reader mr-2"></i> Belum ada buku tersedia
                </p>
            @endforelse
        </div>
    </div>
</x-app-layout>
