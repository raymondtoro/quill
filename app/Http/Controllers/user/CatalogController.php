<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Get all categories for sidebar
        $categories = Kategori::all();

        // Recommended books: top 4 most borrowed
        $recommendedBooks = Buku::withCount('pinjaman')
            ->orderByDesc('pinjaman_count')
            ->take(4)
            ->get();

        // Start main query
        $books = Buku::with('kategori')
            ->withCount('pinjaman')
            ->withAvg('ulasan', 'rating');

        // Handle category filter (multiple checkboxes)
        $categoryIds = $request->input('category', []);
        if (!empty($categoryIds)) {
            // Ensure it’s an array in case only one category is selected
            if (!is_array($categoryIds)) {
                $categoryIds = explode(',', $categoryIds);
            }
            $books = $books->whereIn('kategori_id', $categoryIds);
        }

        // Handle search
        $q = $request->input('q') ?? $request->input('search');

if ($q) {
    $books = $books->where(function ($query) use ($q) {
        $query->where('judul', 'like', "%{$q}%")
              ->orWhere('penulis', 'like', "%{$q}%");
    });
}

        // Handle sorting
        $sort = $request->input('sort', 'newest');
        switch($sort) {
            case 'hot':
                $books = $books->orderByDesc('pinjaman_count');
                break;
            case 'toprated':
                $books = $books->orderByDesc('ulasan_avg_rating');
                break;
            case 'newest':
            default:
                $books = $books->orderByDesc('created_at');
                break;
        }

        // Paginate results (12 per page)
        $books = $books->paginate(12)->withQueryString();

        // If AJAX request (from your JS), return full Blade view
        if ($request->ajax()) {
            // We'll return the same view – your JS extracts #book-grid and pagination
            return view('catalog', compact('books', 'categories', 'recommendedBooks'));
        }

        // Normal page load
        return view('catalog', compact('books', 'categories', 'recommendedBooks'));
    }
}