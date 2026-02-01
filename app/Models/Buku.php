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
        'deskripsi',
        'gambar',
        'jumlah_like',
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
}
