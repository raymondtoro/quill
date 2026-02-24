@extends('layouts.app')

@section('title', 'Quill – Digital Library')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
<link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
@endpush

@section('content')

    {{-- NAVBAR --}}
    @include('partials.navbar')

    <!-- HERO SECTION -->
    <section class="hero-section">

        <div class="hero-content">
            <h1>
                Temukan cerita yang<br>
                dapat mengubah harimu
            </h1>

            <p class="hero-desc">
                Jelajahi ribuan buku untuk semua umur dan rasa penasaran —  
                dipercaya lebih dari <span>200.000+ pembaca</span>.
            </p>
        </div>

        <!-- SEARCH BUTTON -->
        <div>
            <a href="/home" class="search-btn">Jelajahi</a>
        </div>

        <!-- BOOK PNG ROW -->
        <div class="book-row">
            <img src="{{ asset('assets/buku1.jpg') }}" class="book book-left" alt="Buku 1">
            <img src="{{ asset('assets/buku5.jpg') }}" class="book book-mid-1" alt="Buku 5">
            <img src="{{ asset('assets/buku3.jpg') }}" class="book book-mid-2" alt="Buku 3">
            <img src="{{ asset('assets/buku4.jpg') }}" class="book book-right" alt="Buku 4">
        </div>

    </section>

@endsection