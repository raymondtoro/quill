@extends('layouts.app')

@section('title', 'Katalog')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

@endpush

@section('content')


<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">

    <div class="filter-header">
        <div class="filter-icon">
            <i class='bx bx-filter'></i>
        </div>
        <h3>Filter</h3>
    </div>

    <nav>
        <a id="kategori-toggle"
   class="{{ request()->has('category') ? 'active' : '' }}">
    Kategori
    <i class='bx bx-chevron-right'></i>
</a>

        <div id="kategori-dropdown" class="dropdown hidden">
            @foreach($categories as $kategori)
                <label>
                    <input type="checkbox"
                           value="{{ $kategori->id }}"
                           class="category-checkbox"
                           {{ in_array($kategori->id, request('category', [])) ? 'checked' : '' }}>
                    {{ $kategori->nama_kategori }}
                </label>
            @endforeach
        </div>

        <a href="{{ route('catalog') }}"
   class="{{ !request()->has('sort') && !request()->has('q') && !request()->has('search') && !request()->has('category') ? 'active' : '' }}">
   Seluruh
   <i class='bx bx-chevron-right'></i>
</a>

<a href="{{ route('catalog', ['sort' => 'newest']) }}"
   class="{{ request('sort')=='newest' ? 'active' : '' }}">
   Terbaru
   <i class='bx bx-chevron-right'></i>
</a>

<a href="{{ route('catalog', ['sort' => 'toprated']) }}"
   class="{{ request('sort')=='toprated' ? 'active' : '' }}">
   Terfavorit
   <i class='bx bx-chevron-right'></i>
</a>
    </nav>

</aside>

    <!-- Main -->
    <main class="main">

        <!-- Header -->
        <header class="topbar">
            <h1>{{ ucfirst(request('filter', 'Jelajahi')) }}</h1>
            <form id="search-form" class="search-box">
                <i class='bx bx-search'></i>
                <input type="text" name="q" placeholder="Cari buku..." value="{{ request('q') }}">
                <button type="submit">Cari <i class='bx bx-arrow-right'></i></button>
            </form>
        </header>

        <!-- Recommended -->
        <div id="recommendation-section">
        @if(!request()->has('q') && !request()->has('search') && !request()->has('category'))
<section>
    <div class="section-header">
        <h2>Rekomendasi Buku</h2>
    </div>
    <div class="book-row">
        @foreach($recommendedBooks as $book)
            <a href="{{ route('bookdetail', $book->id) }}" class="rec-card">
                <div class="rec-cover">
                    <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
                    <div class="rec-overlay">
                        <span><i class='bx bx-history'></i> {{ $book->pinjaman_count }}</span>
                    </div>
                </div>
                <div class="rec-info">
                    <h4>{{ $book->judul }}</h4>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
</div>

        <!-- All Books -->
        @if(request('q') || request('search'))
    <div class="section-header" style="margin-top:10px;">
        <h2>Hasil pencarian: "{{ request('q') ?? request('search') }}"</h2>
    </div>
@endif
@if($books->total() == 0)
    <p style="opacity:.6;margin-top:10px">
        Tidak ada buku ditemukan untuk "{{ request('q') ?? request('search') }}"
    </p>
@endif
        <section class="story-section">
            <div class="stories-header">
                <h3 id="book-count">{{ $books->total() }} Buku</h3>
                <div class="sort-box">
                    Sort by:
                    <select id="sort-select">
                        <option value="hot" {{ request('sort')=='hot' ? 'selected' : '' }}>Hot</option>
                        <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>Newest</option>
                        <option value="toprated" {{ request('sort')=='toprated' ? 'selected' : '' }}>Top Rated</option>
                    </select>
                </div>
            </div>

            <div id="book-grid" class="story-grid">
                @foreach($books as $book)
                    <a href="{{ route('bookdetail', $book->id) }}" class="story-card">
                        <img src="{{ asset('storage/' . $book->gambar) }}" class="story-cover" alt="{{ $book->judul }}">
                        <div class="story-body">
                            <div>
                                <h4>{{ $book->judul }}</h4>
                                <p class="story-author">by {{ $book->penulis }}</p>
                                <div class="story-stats">
                                    <span><i class='bx bx-history'></i> {{ $book->pinjaman_count }}</span>
                                    <span><i class='bx bx-star'></i> {{ number_format($book->ulasan_avg_rating,1) ?? 0 }}/5</span>
                                    <span><i class='bx bx-book'></i> {{ $book->jumlah_halaman }} halaman</span>
                                </div>
                                <p class="story-desc">{{ $book->deskripsi }}</p>
                            </div>
                            <div class="story-tags">
                                @if($book->kategori)
                                    <span>{{ $book->kategori->nama_kategori }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="pagination">
                {{ $books->withQueryString()->links() }}
            </div>
        </section>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('kategori-toggle');
    const dropdown = document.getElementById('kategori-dropdown');
    const checkboxes = document.querySelectorAll('.category-checkbox');
    const sortSelect = document.getElementById('sort-select');
    const searchForm = document.getElementById('search-form');
    const searchInput = searchForm.querySelector('input[name="q"]');

    // Toggle dropdown
    toggle.addEventListener('click', () => dropdown.classList.toggle('hidden'));

    // Update books via AJAX
    function updateBooks(page = 1) {
    const params = new URLSearchParams();

    const selected = Array.from(checkboxes)
        .filter(cb => cb.checked)
        .map(cb => cb.value);

    // append each selected category as category[]
    selected.forEach(id => params.append('category[]', id));

    // sort & search
    if(sortSelect.value) params.append('sort', sortSelect.value);
    if(searchInput.value) params.append('q', searchInput.value);
    if(page > 1) params.append('page', page);

    fetch('{{ route("catalog") }}?' + params.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        document.getElementById('book-grid').innerHTML = doc.getElementById('book-grid').innerHTML;
        document.querySelector('.pagination').innerHTML = doc.querySelector('.pagination').innerHTML;
        document.getElementById('book-count').textContent = doc.getElementById('book-count').textContent;

        // ✅ update recommendation visibility
    document.getElementById('recommendation-section').innerHTML =
        doc.getElementById('recommendation-section').innerHTML;


        attachPagination();
    });
}

    // Category change
    checkboxes.forEach(cb => cb.addEventListener('change', () => updateBooks()));

    // Sort change
    sortSelect.addEventListener('change', () => updateBooks());

    // Search submit
    searchForm.addEventListener('submit', e => { e.preventDefault(); updateBooks(); });

    // Pagination links
    function attachPagination() {
        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const page = link.getAttribute('href').split('page=')[1];
                updateBooks(page);
            });
        });
    }

    attachPagination(); // initial
});
</script>

@endsection