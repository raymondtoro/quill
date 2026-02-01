<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <title>Register</title>
</head>
<body>
  <div class="auth-wrapper">
    <!-- LEFT -->
    <div class="auth-left">
      <div class="auth-card">
                    

        <h1>Selamat Datang!</h1>
        <p class="subtitle">
          Register untuk melanjutkan ke Quill
        </p>
        <form method="POST" action="{{ route('register') }}">
    @csrf

    <label>Username</label>
    <input
        type="text"
        name="username"
        placeholder="Masukkan username"
        required
    />

    <label>Nama Lengkap</label>
    <input
        type="text"
        name="nama_lengkap"
        placeholder="Masukkan nama lengkap"
        required
    />

    <label>Email</label>
    <input
        type="email"
        name="email"
        placeholder="Masukkan email"
        required
    />

    <label>Password</label>
    <input
        type="password"
        name="password"
        placeholder="Masukkan password"
        required
    />

    <label>Konfirmasi Password</label>
    <input
        type="password"
        name="password_confirmation"
        placeholder="Ulangi password"
        required
    />

    <button type="submit" class="btn">Register</button>
</form>


        <p class="register">
          Sudah punya akun?
          <a href="{{ route('login') }}">Login</a>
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