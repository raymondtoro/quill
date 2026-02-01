<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Detail - Quill</title>

  <link rel="stylesheet" href="{{ asset('css/details.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

</head>
<body>

@include('partials.navbar')

<div class="container">

  <!-- TOP -->
  <div class="top">

    <!-- LEFT -->
    <div class="left">

      <img class="cover" src="https://picsum.photos/260/360?random=1">

      <div class="tags">
        <span>Mindfulness</span>
        <span>Self-Help</span>
        <span>Philosophy</span>
        <span>Life-changing</span>
        <span>Meditation</span>
        <span>Weekend read</span>
      </div>

    </div>

    <!-- CENTER -->
    <div class="center">

      <h1>Judul buku</h1>
      <p class="author">jean</p>

      <h4>Overview</h4>
      <p class="desc">
        In this transformative guide, renowned mindfulness expert Sarah Mitchell
        takes readers on an enlightening journey through the principles of
        conscious living.
      </p>

      <div class="actions">
        <button class="btn-read">
          Mulai baca <i class='bx bx-book-open'></i>
        </button>
        <button class="btn-fav">
          <i class='bx bx-heart'></i> Favourite
        </button>
      </div>

      <div class="stats">
        <div>
          ⭐⭐⭐⭐☆
          <p>4.2 Rating</p>
        </div>
        <div>
          <i class='bx bx-show'></i>
          <p>7.2k Melihat</p>
        </div>
        <div>
          <i class='bx bx-time'></i>
          <p>7h 32m</p>
        </div>
      </div>

    </div>

    <!-- RIGHT -->
    <div class="right">

      <button class="library-btn">
        <i class='bx bx-bookmark'></i> Add to Library
      </button>

      <h4>Table of Contents</h4>

      <div class="chapters">
        <div class="chapter active">Chapter 3: The Power of Now</div>
        <div class="chapter">Chapter 1: Awakening Awareness</div>
        <div class="chapter">Chapter 2: Breath as Anchor</div>
        <div class="chapter">Chapter 4: Mindful Movement</div>
        <div class="chapter">Chapter 5: Living with Purpose</div>
      </div>

    </div>

  </div>


  <!-- REVIEWS -->
  <div class="reviews">

    <h2>Ulasan</h2>

    <div class="review-grid">

      @for($i=1;$i<=2;$i++)
      <div class="review-card">
        <span class="badge">1</span>
        <img src="https://picsum.photos/60/80?random={{$i}}">
        <div>
          <h4>jean</h4>
          <p class="stars">⭐⭐⭐⭐☆</p>
          <p class="text">
            Jelajahi ribuan buku lintas genre untuk setiap usia dan rasa ingin tahu,
            yang dipercaya oleh lebih dari 200.000 pembaca yang terus kembali.
          </p>
        </div>
      </div>
      @endfor

    </div>

  </div>

</div>

</body>
</html>
