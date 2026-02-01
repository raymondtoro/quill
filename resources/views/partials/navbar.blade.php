<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<nav class="navbar">
  <div class="nav-container">

    <!-- Logo -->
    <div class="nav-logo">
      <img src="{{ asset('assets/real.png') }}">
      <span>Quill</span>
    </div>

    <!-- Center Menu -->
    <ul class="nav-links">
      <li><a href="{{ route('user.home') }}">Home</a></li>
      <li><a href="{{ route('catalog') }}">Catalog</a></li>
      <li><a href="{{ route('user.collections') }}">Collections</a></li>
    </ul>

    <!-- Right -->
    <div class="nav-auth">

      @auth
        <!-- Notification -->
        <a href="{{ route('user.notifications') }}" class="icon-btn">
          <i class='bx bx-bell'></i>
          @if(auth()->user()->unreadNotifications->count())
            <span class="badge">
              {{ auth()->user()->unreadNotifications->count() }}
            </span>
          @endif
        </a>

        <!-- Profile -->
        <a href="{{ route('user.profile') }}" class="profile-btn">
          <img src="{{ auth()->user()->avatar
              ? asset('storage/' . auth()->user()->avatar)
              : asset('assets/default-avatar.png') }}">
        </a>

      @else
        <a href="{{ route('login') }}" class="login-btn">Login</a>
        <a href="{{ route('register') }}" class="register-btn">Register</a>
      @endauth

    </div>

  </div>

  <!-- Optional Top Banner -->
  <div class="top-banner"></div>
</nav>
