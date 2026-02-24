<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Koleksi;
use App\Models\Buku;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    /**
     * Show all user collections with a preview of books
     */
    public function index()
    {
        $collections = auth()->user()
            ->koleksi()
            ->with(['books' => fn($q) => $q->latest()->take(3)])
            ->withCount('books')
            ->get();

        return view('user.collections', compact('collections'));
    }

    /**
     * Store a new collection (supports AJAX)
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
    ]);

    $collection = auth()->user()->koleksi()->create([
        'title' => $request->title,
    ]);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'collection' => $collection
        ]);
    }

    return redirect()
        ->route('user.collections')
        ->with('success', 'Koleksi berhasil dibuat!');
}
    /**
     * Add a book to a collection (supports AJAX)
     */
    public function addBook(Koleksi $collection, Buku $buku)
{
    if (!$collection->books()->where('buku_id', $buku->id)->exists()) {
        $collection->books()->attach($buku->id);
    }

    return response()->json([
        'success' => true,
    ]);
}
public function show(Koleksi $collection)
{
    $collection->load('books');

    return view('user.collection-detail', compact('collection'));
}
public function removeBook(Koleksi $collection, Buku $book)
{
    $collection->books()->detach($book->id);

    return back();
}
public function destroy($id)
{
    $collection = Koleksi::findOrFail($id);

    $collection->delete();

    return redirect()->back()->with('success', 'Koleksi berhasil dihapus.');
}
}