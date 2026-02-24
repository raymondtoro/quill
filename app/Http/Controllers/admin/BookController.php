<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * GET /admin/books
     * admin.books.index
     */
    protected function roleRoute($name, $params = [])
{
    $role = auth()->user()->role;
    return route($role.'.'.$name, $params);
}
    public function index(Request $request)
{
    $query = $request->input('q');
    $sort  = $request->input('sort');

    $books = Buku::withAvg('ulasan', 'rating')
                 ->withCount('ulasan');

    if ($query) {
        $books->where(function ($q) use ($query) {
            $q->where('judul', 'like', "%{$query}%")
              ->orWhere('penulis', 'like', "%{$query}%");
        });
    }

    if ($sort === 'latest') {
        $books->orderBy('created_at', 'desc');
    } elseif ($sort === 'oldest') {
        $books->orderBy('created_at', 'asc');
    } elseif ($sort === 'title') {
        $books->orderBy('judul', 'asc');
    } else {
        $books->orderBy('created_at', 'desc');
    }

    $books = $books->paginate(12)->withQueryString();

    return view('admin.books.index', compact('books'));
}

    public function search(Request $request)
{
    $q = $request->get('q', '');

    $books = Buku::where('judul', 'like', "%{$q}%")
        ->orWhere('penulis', 'like', "%{$q}%")
        ->limit(10)
        ->get(['id', 'judul']);

    return response()->json($books);
}


    /**
     * GET /admin/books/create
     * admin.books.create
     */
    public function create()
    {
        $categories = Kategori::all();

        return view('admin.books.create', compact('categories'));
    }

    /**
     * POST /admin/books
     * admin.books.store
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
    'penulis' => 'required|string|max:255',
    'tahun_terbit' => 'nullable|integer',
    'isbn' => 'nullable|string|max:50',
    'penerbit' => 'nullable|string|max:255',
    'jumlah_halaman' => 'nullable|integer',
    'bahasa' => 'nullable|string|max:100',
    'stok' => 'required|integer|min:0',
    'kategori_id' => 'required|exists:kategori,id',
    'gambar' => 'nullable|image|max:10240',
        ]);

        // Upload image if exists
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request
                ->file('gambar')
                ->store('buku', 'public');
        }

        // Default value
        $validated['jumlah_like'] = 0;

        Buku::create($validated);

        return redirect()
    ->to($this->roleRoute('books.index'))
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * GET /admin/books/{book}/edit
     * admin.books.edit
     */
    public function edit(Buku $book)
    {
        $categories = Kategori::all();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * PUT /admin/books/{book}
     * admin.books.update
     */
    public function update(Request $request, Buku $book)
    {
        $validated = $request->validate([
    'judul' => 'required|string|max:255',
    'penulis' => 'required|string|max:255',
    'tahun_terbit' => 'nullable|integer',
    'isbn' => 'nullable|string|max:50',
    'penerbit' => 'nullable|string|max:255',
    'jumlah_halaman' => 'nullable|integer',
    'bahasa' => 'nullable|string|max:100',
    'stok' => 'required|integer|min:0',
    'deskripsi' => 'nullable|string',
    'kategori_id' => 'required|exists:kategori,id',
    'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
]);


        // Replace image if uploaded
        if ($request->hasFile('gambar')) {
            if ($book->gambar && Storage::disk('public')->exists($book->gambar)) {
                Storage::disk('public')->delete($book->gambar);
            }

            $validated['gambar'] = $request
                ->file('gambar')
                ->store('buku', 'public');
        }

        $book->update($validated);

        return redirect()
    ->to($this->roleRoute('books.index'))
            ->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * DELETE /admin/books/{book}
     * admin.books.destroy
     */
    public function destroy(Buku $book)
    {
        if ($book->gambar && Storage::disk('public')->exists($book->gambar)) {
            Storage::disk('public')->delete($book->gambar);
        }

        $book->delete();

        return redirect()
            ->to($this->roleRoute('books.index'))
            ->with('success', 'Buku berhasil dihapus.');
    }
    
}
