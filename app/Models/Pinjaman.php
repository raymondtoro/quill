<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';
    public function user()
{
    return $this->belongsTo(User::class);
}

public function buku()
{
    return $this->belongsTo(Buku::class);
}

}
