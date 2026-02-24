<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function show($id)
    {
        $buku = Buku::with(['ulasan.user'])
            ->withAvg('ulasan', 'rating')
            ->findOrFail($id);

        $isCollected = false;
        $alreadyBorrowed = false;

        if (Auth::check()) {
            $user = Auth::user();

            // Check if already in user's collection
            $isCollected = $user->koleksi()
                ->whereHas('books', fn($q) => $q->where('buku_id', $buku->id))
                ->exists();

            // Check if already borrowed (assuming you have a 'pinjam' relationship)
            $alreadyBorrowed = $user->pinjaman()
                ->where('buku_id', $buku->id)
                ->whereNull('tanggal_kembali') // still not returned
                ->exists();
        }

        return view('bookdetail', compact('buku', 'isCollected', 'alreadyBorrowed'));
    }
}