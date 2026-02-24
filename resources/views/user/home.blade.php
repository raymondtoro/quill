@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/user/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
@endpush

@section('content')
<div class="container">
    
    <div class="main-layout">

        <!-- KIRI -->
        <div class="left-content">

            <div class="hero">
                <h1>Hai {{ Auth::user()->username }},</h1>
                <h2>Kamu ingin membaca apa hari ini?</h2>

                <form action="{{ route('catalog') }}" method="GET" class="search-box">
    <i class="bx bx-search"></i>
    <input 
        type="text" 
        name="search"
        placeholder="Cari buku..."
        value="{{ request('search') }}"
    >
</form>
            </div>

            <h3 class="explore-title">Mari Jelajahi Bersama!</h3>

            @php
    $activeFilter = $filter ?? 'semua';
@endphp

<div class="tabs">
    <a href="{{ route('user.home', ['filter' => 'semua']) }}"
       class="tab {{ $activeFilter == 'semua' ? 'active' : '' }}">Semua</a>

    <a href="{{ route('user.home', ['filter' => 'populer']) }}"
       class="tab {{ $activeFilter == 'populer' ? 'active' : '' }}">Populer</a>

    <a href="{{ route('user.home', ['filter' => 'rekomendasi']) }}"
       class="tab {{ $activeFilter == 'rekomendasi' ? 'active' : '' }}">Terbaru</a>

    <a href="{{ route('user.home', ['filter' => 'disukai']) }}"
       class="tab {{ $activeFilter == 'disukai' ? 'active' : '' }}">Paling Disukai</a>
</div>

            <!-- GRID -->
            <div class="books">
                @forelse ($books as $book)
                    <a href="{{ route('bookdetail', $book->id) }}" class="book-card">

                        <img
                            src="{{ $book->gambar
                                ? asset('storage/'.$book->gambar)
                                : asset('images/placeholder.png') }}"
                            alt="{{ $book->judul }}"
                        >

                        <!-- RATING -->
<div class="stars">
    @php
        // Get average rating from ulasan table
        $averageRating = $book->ulasan()->avg('rating') ?? 0; 
        $averageRating = round($averageRating, 1);

        $fullStars = floor($averageRating);
        $halfStar = ($averageRating - $fullStars) >= 0.5;
    @endphp

    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $fullStars)
            <i class="bx bxs-star"></i>
        @elseif ($i == $fullStars + 1 && $halfStar)
            <i class="bx bxs-star-half"></i>
        @else
            <i class="bx bx-star"></i>
        @endif
    @endfor

    <span>{{ $averageRating }}</span>
</div>

                        <h4>{{ $book->judul }}</h4>
                        <p>oleh {{ $book->penulis }}</p>

                    </a>
                @empty
                    <p style="opacity:.6">Belum ada buku tersedia.</p>
                @endforelse
            </div>

        </div>

        <div class="reading-card">
    <p class="label">Sedang Dibaca</p>

    @if($currentBook)
        <img src="{{ $currentBook->gambar ? asset('storage/'.$currentBook->gambar) : asset('images/placeholder.png') }}" alt="{{ $currentBook->judul }}">
        <h3>{{ $currentBook->judul }}</h3>
        <p class="author">oleh {{ $currentBook->penulis }}</p>

        {{-- ⭐ Rating --}}
        @php
            $averageRating = $currentBook->ulasan()->avg('rating') ?? 0;
            $averageRating = round($averageRating, 1);
            $fullStars = floor($averageRating);
            $halfStar = ($averageRating - $fullStars) >= 0.5;
        @endphp



        {{-- 🎯 Button to reading page --}}
        <a href="{{ route('user.riwayat', $currentBook->id) }}">
            <button>Lihat Detail</button>
        </a>
    @else
        {{-- Placeholder when no borrowed book --}}
        
        <h3>Tidak ada buku yang sedang dipinjam</h3>
        <p class="author">—</p>

        <a href="{{ route('catalog') }}">
            <button>Cari Buku..</button>
        </a>
    @endif
</div>

    </div>
</div>
@endsection