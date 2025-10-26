<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Index → tampilkan semua buku
    public function index()
    {
        $buku = Buku::all();
        return view('seller.index', compact('buku')); // path index di folder seller
    }

    // Form create
    public function create()
    {
        return view('seller.buku.create');
    }

    // Simpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|digits:4',
            'kategori' => 'required|in:fiksi,non-fiksi',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,dipinjam',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('buku-images', 'public');
            $validated['gambar'] = basename($path);
        }

        Buku::create($validated);

        return redirect()->route('seller.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Form edit
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('seller.buku.edit', compact('buku'));
    }

    // Update buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|digits:4',
            'kategori' => 'required|in:fiksi,non-fiksi',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,dipinjam',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // hapus gambar lama jika ada
            if ($buku->gambar && Storage::disk('public')->exists('buku-images/'.$buku->gambar)) {
                Storage::disk('public')->delete('buku-images/'.$buku->gambar);
            }
            $path = $request->file('gambar')->store('buku-images', 'public');
            $validated['gambar'] = basename($path);
        }

        $buku->update($validated);

        return redirect()->route('seller.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    // Hapus buku
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->gambar && Storage::disk('public')->exists('buku-images/'.$buku->gambar)) {
            Storage::disk('public')->delete('buku-images/'.$buku->gambar);
        }

        $buku->delete();

        return redirect()->route('seller.buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    // Detail buku
   // Detail buku
public function show(string $id)
{
    $buku = Buku::findOrFail($id);

    // kalau user login sebagai seller → arahkan ke view admin
    if (auth()->check() && auth()->user()->role === 'seller') {
        return view('seller.buku.show', compact('buku'));
    }

    // kalau siswa → arahkan ke view detail dari dashboard
    return view('buku.show', compact('buku'));
}

}
