<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog</title>

  <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
  <link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

@include('partials.navbar')

<div class="app">

  <!-- Sidebar -->
  <aside class="sidebar">
    <h3 class="logo">Filter</h3>

    <nav>
      <a class="active">Jelajahi</a>
      <a>Kategori</a>
      <a>Terbaru</a>
      <a>Favorit</a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="main">

    <!-- Header -->
    <header class="topbar">
      <h1>Jelajahi</h1>

      <div class="search-box">
  <i class='bx bx-search'></i>
  <input type="text" placeholder="Find the book you like...">
  <button>Cari
    <i class='bx bx-arrow-right'></i>
  </button>
</div>

    </header>

    <!-- Recommendation -->
    <section>
      <div class="section-header">
      <h2>Rekomendasi Buku</h2>
      <a class="view-all">
        Lihat Semua <i class='bx bx-right-arrow-alt'></i>
      </a>
    </div>


      <div class="book-row">
        @for($i=1;$i<=4;$i++)
          <a href="{{ route('details', $i) }}" class="rec-card">
            <div class="rec-cover">
              <img src="https://picsum.photos/200/280?random={{ $i }}">
              <div class="rec-overlay">
                <span><i class='bx bx-show'></i> {{ rand(1200,9500) }}</span>
              </div>
            </div>
            <div class="rec-info">
              <h4>The Midnight Library</h4>
            </div>
          </a>
        @endfor
      </div>
    </section>

    <!-- Story List -->
    <section class="story-section">

      <div class="stories-header">
        <h3>710 Stories</h3>

        <div class="sort-box">
          Sort by:
          <select>
            <option>Hot</option>
            <option>Newest</option>
            <option>Top Rated</option>
          </select>
        </div>
      </div>

      <div class="story-grid">

        @for($i=1;$i<=4;$i++)
          <a href="{{ route('details', $i) }}" class="story-card">

            <!-- LEFT -->
            <img src="https://picsum.photos/200/280?random={{ 60 + $i }}" class="story-cover">

            <!-- RIGHT -->
            <div class="story-body">
              <div>
                <h4>Royals Entangled (Royals Trilogy)</h4>
                <p class="story-author">writtenbyavi_</p>

                <div class="story-stats">
                  <span><i class='bx bx-show'></i> 1.6M</span>
                  <span><i class='bx bx-book'></i> 34 parts</span>
                </div>

                <p class="story-desc">
                  theres 2 options for the book: offline (visit the library & borrow), and online (readable on web like wattpad).
                </p>
              </div>

              <!-- ONLY bottom -->
              <div class="story-tags">
                <span>humor</span>
                <span>strong-female-character</span>
              </div>
            </div>

          </a>
        @endfor

      </div>

    </section>

  </main>
</div>

</body>
</html>
