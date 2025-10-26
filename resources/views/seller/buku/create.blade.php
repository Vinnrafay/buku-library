<x-app-layout>
    <div class="p-8 bg-gray-100 dark:bg-gray-900 min-h-screen flex justify-center">
        <div class="w-full max-w-lg p-6 rounded-lg bg-white dark:bg-gray-800 shadow-lg border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100">
            
            <!-- Judul -->
            <h1 class="font-bold text-2xl mb-6 text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-indigo-600"></i>
                Tambah Buku
            </h1>

            <!-- Form Start -->
            <form action="{{ route('seller.buku.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col space-y-5">
                @csrf

                <!-- Nama Buku -->
                <div>
                    <label for="nama" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-book text-indigo-500"></i> Nama Buku
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama buku"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-layer-group text-indigo-500"></i> Kategori
                    </label>
                    <select id="kategori" name="kategori"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Kategori</option>
                        <option value="fiksi" {{ old('kategori') == 'fiksi' ? 'selected' : '' }}>Fiksi</option>
                        <option value="non-fiksi" {{ old('kategori') == 'non-fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                    </select>
                </div>

                <!-- Penulis -->
                <div>
                    <label for="penulis" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-user text-indigo-500"></i> Penulis
                    </label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}" placeholder="Masukkan nama penulis"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>

                <!-- Penerbit -->
                <div>
                    <label for="penerbit" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-building text-indigo-500"></i> Penerbit
                    </label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" placeholder="Masukkan nama penerbit"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>

                <!-- Tahun Terbit -->
                <div>
                    <label for="tahun_terbit" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-calendar text-indigo-500"></i> Tahun Terbit
                    </label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="Masukkan tahun terbit"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>

                <!-- Stok -->
                <div>
                    <label for="stok" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-box text-yellow-500"></i> Stok Buku
                    </label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok') }}" placeholder="Masukkan stok buku"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-toggle-on text-purple-500"></i> Status Buku
                    </label>
                    <select id="status" name="status"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    </select>
                </div>

                <!-- Gambar -->
                <div>
                    <label for="gambar" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-image text-pink-500"></i> Gambar Buku
                    </label>
                    <input type="file" id="gambar" name="gambar"
                        class="w-full text-gray-900 dark:text-gray-100" />
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block mb-2 font-semibold items-center gap-2">
                        <i class="fa-solid fa-align-left text-blue-400"></i> Deskripsi
                    </label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan Deskripsi Buku" rows="4"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 
                               border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 px-6 py-2 rounded-lg text-white font-semibold transition">
                        <i class="fa-solid fa-save"></i> Simpan
                    </button>
                </div>
            </form>
            <!-- Form End -->
        </div>
    </div>
</x-app-layout>
