<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<nav class="navbar-wrapper">
    <div class="navbar-pill">

        <!-- LEFT: LOGO -->
        <div class="nav-left">
            <img src="{{ asset('assets/real.png') }}" class="logo-img">
            <span class="logo-text">Quill</span>
        </div>

        <!-- CENTER: LINKS -->
        <ul class="nav-center">
            <li><a href="{{ route('user.home') }}">Beranda</a></li>
            <li><a href="{{ route('catalog') }}">Buku</a></li>
            <li><a href="{{ route('user.collections') }}">Koleksi</a></li>
            <li><a href="{{ route('user.riwayat') }}">Riwayat</a></li>
        </ul>

        <!-- RIGHT -->
        <div class="nav-right">
            @auth
                <!-- Notification -->
<div class="notif-wrapper">
    <button class="icon-btn" id="notifToggle">
        <i class='bx bx-bell'></i>

        @php
            $unreadCount = auth()->user()->unreadNotifications->count();
        @endphp

        @if($unreadCount > 0)
            <span class="notif-badge">{{ $unreadCount }}</span>
        @endif
    </button>

    <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-card">

            @forelse(auth()->user()->notifications->take(5) as $notif)
                <div class="notif-item {{ $notif->read_at ? '' : 'unread' }}">

                    <img
    src="{{ data_get($notif->data,'avatar')
        ? asset('storage/'.data_get($notif->data,'avatar'))
        : asset('assets/default-avatar.png') }}"
    class="notif-avatar"
>

                    <div class="notif-content">
                        <div class="notif-name">
                            {{ $notif->data['admin_name'] }}
                        </div>

                        <div class="notif-role">
                            {{ ucfirst($notif->data['admin_role']) }}
                        </div>

                        <div class="notif-text">
                            {{ $notif->data['message'] }}
                        </div>

                        <div class="notif-time">
                            {{ $notif->created_at->diffForHumans() }}
                        </div>
                    </div>

                    @if($notif->data['status'] === 'disetujui')
                        <i class='bx bx-check notif-icon success'></i>
                    @elseif($notif->data['status'] === 'ditolak')
                        <i class='bx bx-x notif-icon reject'></i>
                    @else
                        <i class='bx bx-time notif-icon pending'></i>
                    @endif
                </div>
            @empty
                <p class="notif-empty">Tidak ada notifikasi</p>
            @endforelse

        </div>
    </div>
</div>

                <!-- Avatar -->
                <a href="{{ route('user.profile') }}" class="avatar-btn">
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
</nav>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('notifToggle');
    const dropdown = document.getElementById('notifDropdown');

    toggle?.addEventListener('click', async (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('active');

        if (dropdown.classList.contains('active')) {
            await fetch('/notifications/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            // remove badge immediately (optional UX improvement)
            document.querySelector('.notif-badge')?.remove();
        }
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('.notif-wrapper')) {
            dropdown.classList.remove('active');
        }
    });
});
</script>