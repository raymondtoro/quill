<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/user/collections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
    <title>Document</title>
</head>
<body>
    @include('partials.navbar')
    <section class="collections">

  <div class="collections-header">
    <h1>Koleksi ku</h1>
    <p>Your personal library of curated collections</p>
  </div>

  <div class="collection-grid">

    @for($i=1;$i<=4;$i++)
    <div class="collection-card">

      <div class="collection-cover">
        <img src="https://picsum.photos/200/280?random={{ 100 + $i }}">
        <img src="https://picsum.photos/200/280?random={{ 200 + $i }}">
        <img src="https://picsum.photos/200/280?random={{ 300 + $i }}">
      </div>

      <div class="collection-info">
        <h4>Science Fiction</h4>
        <span>21 books</span>
      </div>

    </div>
    @endfor

  </div>

</section>
<script src=""></script>
</body>
</html>