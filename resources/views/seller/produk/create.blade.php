<x-app-layout>
    <div class="p-8 bg-gray-100 dark:bg-gray-900 min-h-screen flex justify-center">
        <div class="w-full max-w-lg p-6 rounded-lg bg-white dark:bg-gray-800 shadow-lg border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100">
            <h1 class="font-bold text-2xl mb-6 text-gray-900 dark:text-white">Tambah Produk</h1>

            <!-- Form Start -->
            <form action="{{ route('seller.produk.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col space-y-5">
                @csrf

                <!-- Nama Produk -->
                <div>
                    <label for="nama" class="block mb-2 font-semibold">Nama Produk</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama produk"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>

                <!-- Harga & Stok -->
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label for="harga" class="block mb-2 font-semibold">Harga Produk</label>
                        <input type="number" id="harga" name="harga" placeholder="Masukkan harga produk"
                            class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                    </div>
                    <div class="flex-1">
                        <label for="stok" class="block mb-2 font-semibold">Stok Produk</label>
                        <input type="number" id="stok" name="stok" placeholder="Masukkan stok produk"
                            class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block mb-2 font-semibold">Status Produk</label>
                    <select id="status" name="status"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Tidak Aktif</option>
                    </select>
                </div>

                <!-- Gambar -->
                <div>
                    <label for="gambar" class="block mb-2 font-semibold">Gambar Produk</label>
                    <input type="file" id="gambar" name="gambar"
                        class="w-full text-gray-900 dark:text-gray-100" />
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block mb-2 font-semibold">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan Deskripsi Produk" rows="4"
                        class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"></textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 px-6 py-2 rounded-lg text-white font-semibold transition">
                        Simpan
                    </button>
                </div>
            </form>
            <!-- Form End -->
        </div>
    </div>
</x-app-layout>
