<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, Buku $buku)
{
    $data = $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'ulasan' => 'required|string|max:500',
    ]);

    $buku->ulasan()->create([
        'user_id' => auth()->id(),
        'rating' => $data['rating'],
        'ulasan' => $data['ulasan'],
    ]);

    // update cached rating
    $buku->rating_count += 1;
    $buku->rating_avg = (
        ($buku->rating_avg * ($buku->rating_count - 1) + $data['rating'])
        / $buku->rating_count
    );
    $buku->save();

    return back();
}

}
