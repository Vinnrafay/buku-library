<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Form peminjaman untuk siswa
    public function create($id)
    {
        $buku = Buku::findOrFail($id);
        return view('order.create', compact('buku'));
    }

    // Simpan data peminjaman
    public function store(Request $request)
{
    $request->validate([
        'buku_id'         => 'required|exists:bukus,id',
        'tanggal_pinjam'  => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
    ]);

    $buku = Buku::findOrFail($request->buku_id);

    // Cek stok, bukan status
    if ($buku->stok <= 0) {
        return back()->with('error', 'Buku sedang tidak tersedia karena stok habis.');
    }

    // Buat order
    Order::create([
        'user_id'         => Auth::id(),
        'buku_id'         => $buku->id,
        'jumlah'          => 1,
        'tanggal_pinjam'  => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'status'          => 'diproses',
    ]);

    // Jangan update status buku di sini
    // Status hanya diubah saat seller approve

    return redirect()->route('dashboard')->with('success', 'Peminjaman buku berhasil diajukan!');
}


    // Detail buku (optional)
    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('order.show', compact('buku'));
    }

    // Halaman kelola peminjaman untuk seller/admin
    public function index()
    {
        $orders = Order::with(['buku', 'user'])->latest()->get();
        return view('order.index', compact('orders'));
    }

    // Approve peminjaman
    public function approve($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'dipinjam';
        $order->save();

        // Kurangi stok buku
        $order->buku->decrement('stok', $order->jumlah);

        // Update status buku kalau stok habis
        if ($order->buku->stok <= 0) {
            $order->buku->update(['status' => 'dipinjam']);
        }

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    // Decline peminjaman
public function decline($id)
{
    $order = Order::findOrFail($id);
    
    // Ubah status order menjadi 'ditolak'
    $order->status = 'ditolak';
    $order->save();

    // Hanya update status buku kalau memang buku sebelumnya diubah
    // misal kalau status buku masih 'dipinjam' oleh order ini, kembalikan ke 'tersedia'
    $buku = $order->buku;
    if ($buku->status === 'dipinjam') {
        $buku->update(['status' => 'tersedia']);
    }

    return redirect()->back()->with('success', 'Peminjaman telah ditolak!');
}

}
