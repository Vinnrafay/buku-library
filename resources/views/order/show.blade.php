<x-app-layout>
    <div class="p-8 bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto grid gap-6 lg:grid-cols-2">
            
            <!-- Kiri: Gambar Buku -->
            <div class="bg-gray-800/80 rounded-xl shadow-lg overflow-hidden border border-gray-700/30">
                <div class="aspect-[4/3] bg-gray-700/50 relative">
                    @if($buku->gambar)
                        <img src="{{ asset('storage/buku-images/'.$buku->gambar) }}" 
                             alt="{{ $buku->nama }}" 
                             class="w-full h-full object-cover transition-transform duration-300 hover:scale-[1.03]"/>
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-700/30">
                            <div class="flex flex-col items-center gap-3 text-gray-500">
                                <i class="fa-solid fa-book text-5xl"></i>
                                <span class="text-sm font-medium">Tidak ada gambar</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kanan: Detail Buku -->
            <div class="bg-gray-800/80 rounded-xl shadow-lg p-6 relative border border-gray-700/30">
                
                <!-- Status -->
                <span class="absolute top-4 right-4 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                    {{ $buku->status == 'tersedia' ? 'bg-green-100/10 text-green-300 ring-1 ring-green-500/20' : 'bg-red-100/10 text-red-300 ring-1 ring-red-500/20' }}">
                    <i class="fa-solid fa-circle text-[8px]"></i> {{ ucfirst($buku->status) }}
                </span>

                <!-- Nama Buku -->
                <h1 class="text-2xl font-bold text-white mb-4 flex items-center gap-3">
                    <div class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-book text-indigo-400 text-lg"></i>
                    </div>
                    <span class="truncate">{{ $buku->nama }}</span>
                </h1>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <h2 class="text-lg font-semibold text-gray-200 mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-blue-400"></i> Deskripsi
                    </h2>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        {{ $buku->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.' }}
                    </p>
                </div>

                <!-- Info Tambahan -->
                <div class="text-sm text-gray-300 mb-6 space-y-3">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-layer-group text-indigo-400 w-5"></i>
                        <span class="font-semibold w-24">Kategori:</span> 
                        <span>{{ ucfirst($buku->kategori ?? '-') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-pen-nib text-green-400 w-5"></i>
                        <span class="font-semibold w-24">Penulis:</span> 
                        <span>{{ $buku->penulis ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-building-columns text-yellow-400 w-5"></i>
                        <span class="font-semibold w-24">Penerbit:</span> 
                        <span>{{ $buku->penerbit ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar text-purple-400 w-5"></i>
                        <span class="font-semibold w-24">Tahun Terbit:</span> 
                        <span>{{ $buku->tahun_terbit ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-box text-blue-400 w-5"></i>
                        <span class="font-semibold w-24">Stok:</span> 
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $buku->stok > 0 ? 'bg-green-100/10 text-green-300 ring-1 ring-green-500/20' : 'bg-red-100/10 text-red-300 ring-1 ring-red-500/20' }}">
                            {{ $buku->stok ?? 0 }}
                            <i class="fa-solid {{ $buku->stok > 0 ? 'fa-check ml-1' : 'fa-exclamation-triangle ml-1' }}"></i>
                        </span>
                    </div>
                </div>

                <!-- Tombol Pinjam -->
                <a href="{{ route('order.create', $buku->id) }}" 
                   class="flex items-center justify-center gap-2 w-full py-3 rounded-lg bg-indigo-600 text-white font-semibold shadow-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500/50 transition-all duration-200 transform hover:scale-[1.01] {{ $buku->status !== 'tersedia' || $buku->stok <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                   @if($buku->status !== 'tersedia' || $buku->stok <= 0) disabled @endif>
                    <i class="fa-solid fa-book-open-reader"></i>
                    <span>Pinjam Buku Ini</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>