<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku'; // 👈 IMPORTANT (avoid "bukus")

    protected $fillable = [
        'judul',
        'penulis',
        'tahun_terbit',
        'isbn',
        'penerbit',
        'jumlah_halaman',
        'bahasa',
        'stok',
        'deskripsi',
        'gambar',
        'kategori_id',
    ];

    // default value safety
    protected $attributes = [
        'jumlah_like' => 0,
    ];

    // ================= RELATIONSHIPS ================= //

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'buku_id');
    }
    public function koleksi()
{
    return $this->belongsToMany(Koleksi::class, 'koleksi_buku');
}
public function pinjaman() {
    return $this->hasMany(Pinjaman::class);
}
}
