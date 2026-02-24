<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koleksi extends Model
{
    protected $table = 'koleksi';

    protected $fillable = [
        'user_id',
        'title',
        'description'
    ];

    // 🔥 Add this
    public function books()
    {
        return $this->belongsToMany(Buku::class, 'koleksi_buku');
    }

    // optional but recommended
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}