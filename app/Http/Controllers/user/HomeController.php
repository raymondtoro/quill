<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function home(Request $request)
{
    $filter = $request->query('filter', 'semua');

    $booksQuery = Buku::query();

switch ($filter) {

    case 'populer':
        // most reviews count
        $booksQuery->withCount('ulasan')
                   ->orderByDesc('ulasan_count');
        break;

    case 'rekomendasi':
        // newest books
        $booksQuery->latest(); 
        break;

    case 'disukai':
        // highest average rating
        $booksQuery->withAvg('ulasan', 'rating')
                   ->orderByDesc('ulasan_avg_rating');
        break;

    default:
        $booksQuery->latest();
        break;
}

$books = $booksQuery->get();

    // CURRENT ACTIVE BORROW ONLY
    $pinjaman = Auth::user()
    ->pinjaman()
    ->where('status', 'disetujui')
    ->latest()
    ->with('buku')
    ->first();

    $currentBook = $pinjaman?->buku;

    return view('user.home', compact('books', 'currentBook', 'filter'));
}
}