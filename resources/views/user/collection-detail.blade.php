@extends('layouts.app')

@section('title', $collection->title . ' — Quill')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/collection-detail.css') }}">
@endpush

@section('content')
<section class="collection-detail">

    {{-- HEADER --}}
    <div class="collection-header">

    <div class="left">
        <a href="{{ route('user.collections') }}" class="back-link">
            ← Kembali
        </a>

        <h1>{{ $collection->title }}</h1>
    </div>

    <div class="right">

        <input type="text"
               id="searchInput"
               placeholder="Cari buku di koleksi ini...">

        {{-- ADD BOOK BUTTON --}}
        <a href="{{ route('catalog', $collection) }}"
           class="add-book-btn">
            <i class='bx bx-plus'></i>
            Tambah Buku
        </a>

    </div>

</div>

    {{-- BOOK GRID --}}
<div class="book-grid" id="bookGrid">

    @forelse($collection->books as $book)
    <div class="book-card">

        {{-- COVER (clickable) --}}
        <a href="{{ route('bookdetail', $book) }}" class="book-cover">
            <img src="{{ asset('storage/'.$book->gambar) }}"
                 alt="{{ $book->judul }}">
        </a>

        {{-- 3 DOT MENU --}}
        <div class="book-menu">
            <i class='bx bx-dots-horizontal-rounded'></i>

            <div class="dropdown">
                <form method="POST"
                      action="{{ route('user.collections.remove', [$collection, $book]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="remove-btn">
                        Hapus dari koleksi
                    </button>
                </form>
            </div>
        </div>

        {{-- INFO --}}
        <div class="book-info">
            <h4>{{ $book->judul }}</h4>
            <span>{{ $book->penulis }}</span>

            <div class="book-meta">
                <span class="genre">
                    {{ $book->kategori?->nama_kategori ?? 'General' }}
                </span>
            </div>
        </div>

    </div>
    @empty
        <div class="empty-state">
            <p>Belum ada buku di koleksi ini.</p>
        </div>
    @endforelse

</div>

</section>
@endsection
@push('scripts')
<script>
document.getElementById('searchInput')?.addEventListener('input', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('.book-card').forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(value)
            ? 'block'
            : 'none';
    });
});
</script>
@endpush