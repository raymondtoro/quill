<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- fonts FIRST -->
    <link rel="stylesheet" href="{{ asset('styles/fonts.css') }}">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/partials/sidebar.css') }}">
    
    <!-- base styles -->
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">


    <!-- Page-specific CSS -->
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    @include('partials.sidebar')

    <!-- Main Admin Content -->
    <div class="dashboard">
        @yield('content')
    </div>

    <!-- Bootstrap JS (REQUIRED for modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Scripts -->
    <script src="{{ asset('js/sidebar.js') }}"></script>

    @stack('scripts')
</body>
</html>
