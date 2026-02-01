<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;

class BookController extends Controller
{
    /**
     * GET /admin/books
     * admin.books.index
     */
    public function index()
    {
        $books = Buku::latest()->get();

        return view('admin.books.index', compact('books'));
    }

    /**
     * GET /admin/books/create
     * admin.books.create
     */
    public function create()
    {
        return view('admin.books.create');
    }

    /**
     * GET /admin/books/{book}/edit
     * admin.books.edit
     */
    public function edit(Buku $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    /**
     * DELETE /admin/books/{book}
     * admin.books.destroy
     */
    public function destroy(Buku $book)
    {
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
