@extends('layouts.admin')

@section('title', 'Manajemen Buku')

{{-- Page-specific CSS --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/books.css') }}">
@endpush

@section('content')
@php
    $role = auth()->user()->role;
@endphp
<header class="page-header">
    <div>
        <h1>Manajemen Buku</h1>
        <p>Kelola buku Anda di sini</p>
    </div>
</header>

{{-- ACTION BAR --}}
<section class="actions">
    <div class="actions-wrapper">

        {{-- SEARCH BOX --}}
        <div class="search-box">
            <i class="bx bx-search"></i>
            <input 
                type="text" 
                id="bookSearch" 
                placeholder="Cari buku..."
            >
            <div id="searchResults" class="search-results"></div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="buttons">
            <a href="{{ route(auth()->user()->role.'.books.create') }}" class="btn-primary">
                Tambah +
            </a>

            <div class="sort-wrapper">
                <select id="sortSelect" class="btn-outline">
                    <option value="">Urutkan</option>
                    <option value="latest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                    <option value="title">Judul A–Z</option>
                </select>
            </div>
        </div>

    </div>
</section>

{{-- BOOK GRID --}}
@if($books->isEmpty())
    <p class="empty-state">Belum ada buku.</p>
@else
    <section class="books-grid">
        @foreach ($books as $book)
            <div class="book-card" data-created="{{ $book->created_at->timestamp }}">

                <div class="cover">
                    <img
                        src="{{ $book->gambar ? asset('storage/' . $book->gambar) : asset('images/placeholder.png') }}"
                        alt="{{ $book->judul }}"
                    >
                </div>

                <div class="book-info">
                    <h3>{{ $book->judul }}</h3>
                    <p class="author">oleh {{ $book->penulis }}</p>

                    @php
                    $rating = round($book->ulasan_avg_rating ?? 0, 1);
                    $fullStars = floor($rating);
                    $halfStar = ($rating - $fullStars) >= 0.5;
                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                @endphp


                    <div class="rating">
                        <div class="stars">
                            {{-- Full stars --}}
                            @for ($i = 0; $i < $fullStars; $i++)
                                <i class="bx bxs-star"></i>
                            @endfor

                            {{-- Half star --}}
                            @if ($halfStar)
                                <i class="bx bxs-star-half"></i>
                            @endif

                            {{-- Empty stars --}}
                            @for ($i = 0; $i < $emptyStars; $i++)
                                <i class="bx bx-star"></i>
                            @endfor
                        </div>

                        

                        <span class="score">{{ number_format($rating, 1) }}</span>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="{{ route(auth()->user()->role.'.books.edit', $book->id) }}" class="btn-icon edit">
                        <i class="bx bx-edit"></i>
                    </a>

                    <button 
                        class="btn-icon delete" 
                        type="button"
                        onclick="openDeleteModal({{ $book->id }}, '{{ addslashes($book->judul) }}')"
                    >
                        <i class="bx bx-trash"></i>
                    </button>
                </div>

            </div>
        @endforeach
    </section>

    {{-- PAGINATION --}}
    @if($books->hasPages())
        <div class="pagination">
            {{ $books->links() }}
        </div>
    @endif
@endif

{{-- DELETE MODAL --}}
<div class="modal" id="deleteModal">
    <div class="modal-box">
        <h3>Hapus Buku?</h3>
        <p id="deleteBookTitle">Data ini akan dihapus permanen.</p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Page-specific JS --}}
@push('scripts')
<script src="{{ asset('js/sidebar.js') }}"></script>
<script src="{{ asset('js/adminbooks.js') }}"></script>
<script>
    function openDeleteModal(bookId, bookTitle) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    const title = document.getElementById('deleteBookTitle');

    form.action = `/${@json($role)}/books/${bookId}`; // make sure route matches
    title.textContent = `Apakah Anda yakin ingin menghapus buku "${bookTitle}"?`;

    modal.classList.add('show'); // fade in
}

function closeModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('show'); // fade out
}

</script>
@endpush
