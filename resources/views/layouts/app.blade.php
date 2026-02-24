<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Quill')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Navbar CSS -->
    <link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">

    <!-- Page-specific CSS -->
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Page Content -->
    <main class="page-content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
