<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <title>Login</title>
</head>
<body>
  <div class="auth-wrapper">
    <!-- LEFT -->
    <div class="auth-left">
      <div class="auth-card">
                   

        <h1>Selamat Datang Kembali!</h1>
        <p class="subtitle">
          Login untuk melanjutkan ke Quill
        </p>
        
       @if (session('error'))
  <div class="auth-error">
    {{ session('error') }}
  </div>
@endif

@if ($errors->any())
  <div class="auth-error">
    {{ $errors->first() }}
  </div>
@endif


      <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukan email" required />

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukan password" required />

        <button type="submit" class="btn">Login</button>
      </form>


        <p class="register">
          Belum punya akun?
          <a href="{{ route('register') }}">Register</a>
        </p>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="book">

    <!-- BACK COVER -->
    <div class="back-cover"></div>

    <!-- PAGES -->
    <div class="page"></div>
    <div class="page"></div>
    <div class="page"></div>
    <div class="page"></div>
    <div class="page"></div>

    <!-- LAST PAGE (LOGO) -->
    <div class="last-page">
        <img src="assets/real.png" alt="Quill Logo">
        <h2>Quill</h2>
    </div>

    <!-- FRONT COVER -->
    <div class="cover"></div>

</div>
    </div>
</div>


  <script src="https://unpkg.com/three@0.158.0/build/three.min.js"></script>
  <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>