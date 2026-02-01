<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quill – Digital Library</title>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
</head>

<body>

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

        <!-- SEARCH BOX -->
        <div>
            <a href="/home" class="search-btn">Jelajahi</a>
        </div>

        <!-- BOOK PNG ROW -->
        <div class="book-row">
            <img src="{{ asset('assets/buku1.jpg') }}" class="book book-left">
            <img src="{{ asset('assets/buku5.jpg') }}" class="book book-mid-1">
            <img src="{{ asset('assets/buku3.jpg') }}" class="book book-mid-2">
            <img src="{{ asset('assets/buku4.jpg') }}" class="book book-right">
        </div>

    </section>

</body>
</html>
