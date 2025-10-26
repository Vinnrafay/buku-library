<x-app-layout>
    <div class="p-6 bg-gray-50 dark:bg-gray-900 min-h-screen">
        
        <!-- Header -->
        <h1 class="text-2xl font-bold mb-8 text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <i class="fa-solid fa-book-open text-indigo-500 dark:text-indigo-300"></i>
            Selamat Datang, {{ Auth::user()->name }}
        </h1>

        <!-- Daftar Buku -->
        <div class="grid md:grid-cols-5 sm:grid-cols-3 grid-cols-2 gap-4">
            @forelse ($buku as $item)
                @if($item->stok > 0)
                <div class="group relative rounded-lg bg-white dark:bg-gray-800 shadow-sm border border-gray-200 dark:border-gray-700 
                            hover:shadow-lg hover:-translate-y-0.5 transform transition duration-200 ease-in-out">
                    
                    <!-- Gambar Buku -->
                    <div class="overflow-hidden rounded-t-lg bg-gray-50 dark:bg-gray-700 flex justify-center items-center h-48">
                        @if($item->gambar)
                            <img src="{{ asset('storage/buku-images/'.$item->gambar) }}" 
                                 alt="{{ $item->nama }}" 
                                 class="max-h-40 w-auto object-contain transition duration-300 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fa-solid fa-book text-3xl text-gray-400"></i>
                            </div>
                        @endif

                        <!-- Badge Status & Stok -->
                        <span class="absolute top-2 left-2 text-xs font-medium px-2 py-0.5 rounded-full 
                                     bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200 shadow-sm">
                            <i class="fa-solid fa-circle text-[8px] mr-1"></i> 
                            Tersedia – {{ $item->stok }} buku
                        </span>
                    </div>

                    <!-- Info Buku -->
                    <div class="p-4">
                        <h2 class="font-semibold text-sm text-gray-800 dark:text-gray-100 mb-1 line-clamp-1 flex items-center gap-1">
                            <i class="fa-solid fa-book text-indigo-400"></i> {{ $item->nama }}
                        </h2>

                        <!-- Badge Kategori -->
                        @php
                            $kategoriColor = match($item->kategori) {
                                'fiksi' => 'bg-blue-50 text-blue-700 dark:bg-blue-800 dark:text-blue-100',
                                'non-fiksi' => 'bg-green-50 text-green-700 dark:bg-green-800 dark:text-green-100',
                                default => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-100',
                            };
                        @endphp
                        <span class="inline-block mb-2 px-2 py-0.5 text-xs font-medium rounded-full {{ $kategoriColor }}">
                            {{ ucfirst($item->kategori) ?? '-' }}
                        </span>

                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-3 line-clamp-2 leading-relaxed">
                            {{ Str::limit($item->deskripsi, 50, '...') }}
                        </p>

                        <!-- Tombol Pinjam -->
                        <a href="{{ route('order.create', $item->id) }}" 
                           class="flex items-center justify-center gap-2 w-full bg-indigo-500 
                                  hover:bg-indigo-600 text-white py-2 rounded-md font-medium text-sm transition">
                            <i class="fa-solid fa-book-reader"></i> Pinjam Buku
                        </a>
                    </div>
                </div>
                @endif
            @empty
                <p class="col-span-full text-center text-gray-500 dark:text-gray-400 italic text-base">
                    <i class="fa-solid fa-book-open-reader mr-2"></i> Belum ada buku tersedia
                </p>
            @endforelse
        </div>
    </div>
</x-app-layout>