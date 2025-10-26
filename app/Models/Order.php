<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',          // siswa yang pinjam
        'buku_id',          // buku yang dipinjam
        'tanggal_pinjam',   // tanggal mulai pinjam
        'tanggal_kembali',  // tanggal pengembalian
        'status',           // diproses, dipinjam, dikembalikan
    ];

    // Relasi ke User (Siswa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
