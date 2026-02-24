<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'tanggal_kembali',
        'denda',
        'status'
    ];

    protected $casts = [
    'tanggal_peminjaman'   => 'datetime',
    'tanggal_pengembalian' => 'datetime',
    'tanggal_kembali'      => 'datetime',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Auto check overdue
    public function getIsOverdueAttribute()
    {
        if ($this->status !== 'disetujui') return false;

        return now()->greaterThan($this->tanggal_pengembalian);
    }
}