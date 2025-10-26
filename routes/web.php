<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;

Route::get('/', function () {
    return view('welcome');
});
// =======================
// 🔹 DASHBOARD
// =======================
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'seller') {
        return redirect()->route('seller.index');
    }

    // Ambil buku yang stok > 0 (tetap tampil di dashboard)
    $buku = Buku::where('stok', '>', 0)->latest()->get();

    return view('dashboard', compact('buku'));
})->middleware(['auth', 'verified'])->name('dashboard');

// =======================
// 🔹 PROFILE USER
// =======================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =======================
// 🔹 ADMIN / SELLER
// =======================
Route::middleware(['auth', 'verified', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        // Halaman utama seller (kelola buku)
        Route::get('/', [SellerController::class, 'index'])->name('index');

        // CRUD buku
        Route::resource('buku', BukuController::class);

        // Kelola peminjaman
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{id}/approve', [OrderController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{id}/decline', [OrderController::class, 'decline'])->name('orders.decline');
    });

// =======================
// 🔹 SISWA (non-seller)
// =======================
Route::middleware(['auth', 'verified'])->group(function () {
    // Detail buku
    Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.show');

    // Form & submit peminjaman
    Route::prefix('order')->name('order.')->group(function () {
        Route::get('/create/{id}', [OrderController::class, 'create'])->name('create');
        Route::post('/store', [OrderController::class, 'store'])->name('store');
        Route::get('/show/{id}', [OrderController::class, 'show'])->name('show');
    });
});

require __DIR__ . '/auth.php';
