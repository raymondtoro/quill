<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * GET /admin/kategori
     * admin.kategori.index
     */
    public function index()
    {
        // Before (collection)
$categories = Kategori::withCount('buku')->latest()->get();

// After (paginator)
$categories = Kategori::withCount('buku')->latest()->paginate(10); // 10 items per page

        return view('admin.category', compact('categories'));
    }

    /**
     * POST /admin/kategori
     * admin.kategori.store
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * PUT /admin/kategori/{kategori}
     * admin.kategori.update
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * DELETE /admin/kategori/{kategori}
     * admin.kategori.destroy
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
