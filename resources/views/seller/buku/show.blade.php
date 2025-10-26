<x-app-layout>
    <div class="p-8 bg-gray-950 min-h-screen flex justify-center">
        <div class="w-full max-w-2xl p-6 rounded-xl bg-gray-800 shadow-xl border border-indigo-500/30">
            
            <!-- Judul -->
            <h1 class="font-bold text-2xl mb-6 text-white flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600/30 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-book-open text-indigo-300 text-xl"></i>
                </div>
                <span class="truncate">Detail Buku</span>
            </h1>

            <!-- Gambar -->
            <div class="mb-6">
                @if($buku->gambar)
                    <img src="{{ asset('storage/buku-images/'.$buku->gambar) }}" 
                         alt="{{ $buku->nama }}" 
                         class="w-full h-64 object-cover rounded-lg shadow-lg border border-indigo-500/30 transition-transform duration-300 hover:scale-[1.02]"/>
                @else
                    <div class="w-full h-64 flex items-center justify-center rounded-lg bg-gray-700 border border-indigo-500/30">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <i class="fa-solid fa-image text-5xl text-indigo-400"></i>
                            <span class="text-sm font-medium">Tidak ada gambar</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Info Buku -->
            <div class="space-y-4 mb-8">
                <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-lg">
                    <i class="fa-solid fa-book text-indigo-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Nama Buku:</span>
                    <span class="text-white font-medium truncate">{{ $buku->nama }}</span>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/30 rounded-lg">
                    <i class="fa-solid fa-layer-group text-indigo-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Kategori:</span>
                    <span class="text-gray-100">{{ ucfirst($buku->kategori ?? '-') }}</span>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/30 rounded-lg">
                    <i class="fa-solid fa-user-pen text-emerald-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Penulis:</span>
                    <span class="text-gray-100">{{ $buku->penulis ?? '-' }}</span>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/30 rounded-lg">
                    <i class="fa-solid fa-building-columns text-amber-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Penerbit:</span>
                    <span class="text-gray-100">{{ $buku->penerbit ?? '-' }}</span>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/30 rounded-lg">
                    <i class="fa-solid fa-calendar text-purple-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Tahun Terbit:</span>
                    <span class="text-gray-100">{{ $buku->tahun_terbit ?? '-' }}</span>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-lg">
                    <i class="fa-solid fa-box text-cyan-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Stok:</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                        {{ $buku->stok > 0 ? 'bg-green-600/20 text-green-100 ring-1 ring-green-400/50' : 'bg-red-600/20 text-red-100 ring-1 ring-red-400/50' }}">
                        {{ number_format($buku->stok, 0, ',', '.') }}
                        <i class="fa-solid {{ $buku->stok > 0 ? 'fa-check ml-1.5' : 'fa-exclamation-triangle ml-1.5' }}"></i>
                    </span>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-lg">
                    <i class="fa-solid fa-circle-info text-teal-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Status:</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                        {{ $buku->status === 'tersedia' ? 'bg-green-600/20 text-green-100 ring-1 ring-green-400/50' : 'bg-red-600/20 text-red-100 ring-1 ring-red-400/50' }}">
                        <i class="fa-solid {{ $buku->status === 'tersedia' ? 'fa-circle-check' : 'fa-circle-xmark' }} text-xs"></i>
                        {{ ucfirst($buku->status) }}
                    </span>
                </div>
                
                <div class="flex items-start gap-3 p-4 bg-gray-800/30 rounded-lg">
                    <i class="fa-solid fa-align-left text-blue-400 w-6"></i>
                    <span class="font-semibold w-32 text-white pt-1">Deskripsi:</span>
                    <p class="text-gray-100 leading-relaxed">{{ $buku->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.' }}</p>
                </div>
                
                <div class="flex items-center gap-3 p-3 bg-gray-800/30 rounded-lg">
                    <i class="fa-solid fa-clock text-gray-400 w-6"></i>
                    <span class="font-semibold w-32 text-white">Terakhir diperbarui:</span>
                    <span class="text-sm text-gray-100">{{ $buku->updated_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex flex-col sm:flex-row justify-end gap-3">
                <a href="{{ route('seller.buku.index') }}" 
                   class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-gray-600 hover:bg-gray-500 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02] w-full sm:w-auto">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span class="hidden sm:inline">Kembali</span>
                </a>
                <a href="{{ route('seller.buku.edit', $buku->id) }}" 
                   class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02] w-full sm:w-auto">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span class="hidden sm:inline">Edit</span>
                </a>
                <form action="{{ route('seller.buku.destroy', $buku->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Yakin mau hapus buku \"{{ $buku->nama }}\"?')"
                            class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-red-600 hover:bg-red-500 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02] w-full sm:w-auto">
                        <i class="fa-solid fa-trash"></i>
                        <span class="hidden sm:inline">Hapus</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>