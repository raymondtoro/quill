<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;

class RiwayatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $pinjaman = Pinjaman::with('buku')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('user.riwayat', [
            'pinjaman' => $pinjaman,
            'total' => $pinjaman->count(),
            'pending' => $pinjaman->where('status', 'pending')->count(),
            'dipinjam' => $pinjaman->where('status', 'disetujui')->count(),
            'dikembalikan' => $pinjaman->where('status', 'dikembalikan')->count(),
        ]);
    }
}