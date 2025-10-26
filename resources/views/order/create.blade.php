<x-app-layout>
    <div class="p-6 md:p-8 bg-gray-50 dark:bg-gray-900 min-h-screen">

        <!-- Breadcrumbs -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                        <i class="fa-solid fa-house mr-1"></i> Dashboard
                    </a>
                </li>
                <li aria-hidden="true">
                    <i class="fa-solid fa-chevron-right text-gray-400 mx-2"></i>
                </li>
                <li class="inline-flex items-center">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center">
                        <i class="fa-solid fa-book mr-1"></i> {{ $buku->nama }}
                    </span>
                </li>
            </ol>
        </nav>

        <div class="grid md:grid-cols-2 gap-6 md:gap-8 max-w-7xl mx-auto">

            <!-- LEFT SIDE -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <!-- Gambar Buku -->
                <div class="aspect-video bg-gray-100 dark:bg-gray-700">
                    @if($buku->gambar)
                        <img src="{{ asset('storage/buku-images/'.$buku->gambar) }}" 
                             alt="{{ $buku->nama }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fa-solid fa-image text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>

                <!-- Deskripsi -->
                <div class="p-5 md:p-6">
                    <h2 class="text-lg md:text-xl font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-align-left text-indigo-500"></i> Deskripsi Buku
                    </h2>
                    <div class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                        {!! nl2br(e($buku->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.')) !!}
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="space-y-6">

                <!-- Info Buku -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 md:p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-indigo-500"></div>

                    <h1 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3 mt-2 flex items-center gap-2">
                        <i class="fa-solid fa-book text-indigo-500"></i>
                        {{ $buku->nama }}
                    </h1>

                    <!-- Kategori Badge -->
                    @php
                        $kategoriColor = match($buku->kategori) {
                            'fiksi' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                            'non-fiksi' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                        };
                    @endphp
                    <span class="inline-block mb-3 px-2 py-1 text-xs font-semibold rounded-full {{ $kategoriColor }}">
                        {{ ucfirst($buku->kategori) ?? '-' }}
                    </span>

                    <!-- Info Detail -->
                    <div class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                        <p><i class="fa-solid fa-user text-indigo-500 mr-1"></i> <span class="font-semibold">Penulis:</span> {{ $buku->penulis ?? '-' }}</p>
                        <p><i class="fa-solid fa-building-columns text-indigo-500 mr-1"></i> <span class="font-semibold">Penerbit:</span> {{ $buku->penerbit ?? '-' }}</p>
                        <p><i class="fa-solid fa-calendar text-indigo-500 mr-1"></i> <span class="font-semibold">Tahun Terbit:</span> {{ $buku->tahun_terbit ?? '-' }}</p>
                        <p><i class="fa-solid fa-box text-yellow-500 mr-1"></i> <span class="font-semibold">Stok:</span> {{ $buku->stok ?? 0 }}</p>
                        <p><i class="fa-solid fa-toggle-on text-purple-500 mr-1"></i> <span class="font-semibold">Status:</span> 
                            <span class="{{ $buku->status == 'aktif' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                {{ ucfirst($buku->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Form Peminjaman -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 md:p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-hand-holding text-indigo-500"></i> Form Peminjaman Buku
                    </h2>

                    <form action="{{ route('order.store') }}" method="POST" class="space-y-4 md:space-y-5">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                        <!-- Nama Peminjam -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 items-center gap-2">
                                <i class="fa-solid fa-user text-indigo-500"></i> Nama Peminjam
                            </label>
                            <input type="text" name="nama_peminjam" value="{{ Auth::user()->name }}" readonly
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                          bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                        </div>

                        <!-- Tanggal Pinjam -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 items-center gap-2">
                                <i class="fa-solid fa-calendar-day text-indigo-500"></i> Tanggal Pinjam
                            </label>
                            <input type="date" name="tanggal_pinjam" required
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 
                                          focus:ring-indigo-500 focus:border-transparent focus:outline-none">
                        </div>

                        <!-- Tanggal Kembali -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 items-center gap-2">
                                <i class="fa-solid fa-calendar-check text-indigo-500"></i> Tanggal Kembali
                            </label>
                            <input type="date" name="tanggal_kembali" required
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 
                                          focus:ring-indigo-500 focus:border-transparent focus:outline-none">
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 items-center gap-2">
                                <i class="fa-solid fa-note-sticky text-indigo-500"></i> Catatan (Opsional)
                            </label>
                            <textarea name="catatan" rows="3"
                                      class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                             bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 
                                             focus:ring-indigo-500 focus:border-transparent focus:outline-none resize-none"></textarea>
                        </div>

                        <!-- Tombol -->
                        <button type="submit"
                                class="w-full py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 
                                       text-white font-semibold shadow-sm hover:shadow-md 
                                       transition-all duration-200 text-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-book-open"></i> Pinjam Sekarang
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
