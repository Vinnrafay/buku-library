<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('seller.index', compact('produk'));
    }

    public function create()
    {
        return view('seller.produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('produk-images', 'public');
            $validated['gambar'] = basename($path);
        }

        Produk::create($validated);

        return redirect()->route('seller.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('seller.produk.edit', compact('produk'));
    }

    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // hapus gambar lama
            if ($produk->gambar && Storage::disk('public')->exists('produk-images/'.$produk->gambar)) {
                Storage::disk('public')->delete('produk-images/'.$produk->gambar);
            }

            $path = $request->file('gambar')->store('produk-images', 'public');
            $validated['gambar'] = basename($path);
        }

        $produk->update($validated);

        return redirect()->route('seller.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && Storage::disk('public')->exists('produk-images/'.$produk->gambar)) {
            Storage::disk('public')->delete('produk-images/'.$produk->gambar);
        }

        $produk->delete();

        return redirect()->route('seller.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
