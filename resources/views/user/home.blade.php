<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quill - Home</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/user/home.css') }}">
  <link rel="stylesheet" href="/css/partials/navbar.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
@include('partials.navbar')
<div class="container">

  <div class="main-layout">

    <!-- LEFT -->
    <div class="left-content">

      <!-- HERO -->
      <div class="hero">
        <h1>Hi John,</h1>
        <h2>What do you feel like reading today?</h2>

        <div class="search-box">
  <i class='bx bx-search'></i>
  <input type="text" placeholder="Search books, genres, authors...">
</div>

      </div>

      <!-- TABS -->
      <h3 class="explore-title">Let's Explore Together!</h3>

      <div class="tabs">
        <button class="tab active">All</button>
        <button class="tab">Popular</button>
        <button class="tab">Recommended</button>
        <button class="tab">Most Favored</button>
      </div>

      <!-- BOOK GRID -->
      <div class="books">
        @for ($i = 0; $i < 8; $i++)
          <div class="book-card">
            <img src="https://picsum.photos/200/300?random={{ $i }}">
            <div class="stars">★★★★★ <span>4.2</span></div>
            <h4>The Last Horizon</h4>
            <p>by Sarah Mitchell</p>
          </div>
        @endfor
      </div>

    </div>

    <!-- RIGHT -->
    <div class="right-sidebar">
      <div class="reading-card">
        <p class="label">Currently Reading</p>

        <img src="https://picsum.photos/200/300?random=22">

        <h3>Atomic Habits</h3>
        <p class="author">by James Clear</p>

        <div class="stars">★★★★★</div>

        <div class="progress">
          <div style="width:68%"></div>
        </div>

        <button>Continue Reading</button>
      </div>
    </div>

  </div>

</div>

</body>
</html>
