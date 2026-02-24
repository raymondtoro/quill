@php
    $role = auth()->user()->role;
@endphp

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-toggle" id="sidebarToggle">
        <i class='bx bx-menu'></i>
    </div>

    <nav class="sidebar-nav">

        <a href="{{ route($role.'.dashboard') }}"
           class="nav-link {{ Route::is($role.'.dashboard') ? 'active' : '' }}">
            <i class='bx bx-line-chart'></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route($role.'.users.index') }}"
           class="nav-link {{ Route::is($role.'.users.*') ? 'active' : '' }}">
            <i class='bx bx-group'></i>
            <span>Pengguna</span>
        </a>

        <a href="{{ route($role.'.books.index') }}"
           class="nav-link {{ Route::is($role.'.books.*') ? 'active' : '' }}">
            <i class='bx bx-book'></i>
            <span>Buku</span>
        </a>

        <a href="{{ route($role.'.category.index') }}"
           class="nav-link {{ Route::is($role.'.category.*') ? 'active' : '' }}">
            <i class='bx bx-purchase-tag'></i>
            <span>Kategori</span>
        </a>

        <a href="{{ route($role.'.peminjaman.index') }}"
           class="nav-link {{ Route::is($role.'.peminjaman.*') ? 'active' : '' }}">
            <i class='bx bx-history'></i>
            <span>Peminjaman</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

        <a href="#" class="nav-link" onclick="openLogoutModal(event)">
            <i class='bx bx-log-out'></i><span>Logout</span>
        </a>
    </div>

    <!-- Logout Modal -->
    <div id="logoutModal" class="modal">
        <div class="modal-content slide-up">
            <h3>Konfirmasi Logout</h3>
            <p>Apakah Anda yakin ingin keluar dari akun?</p>
            <div class="modal-actions">
                <button class="btn cancel" onclick="closeLogoutModal()">Batal</button>
                <button class="btn confirm" onclick="confirmLogout()">Ya, Logout</button>
            </div>
        </div>
    </div>

</aside>

<script>
function openLogoutModal(e) {
    e.preventDefault();
    document.getElementById("logoutModal").style.display = "flex";
}
function closeLogoutModal() {
    document.getElementById("logoutModal").style.display = "none";
}
function confirmLogout() {
    document.getElementById("logout-form").submit();
}
</script>

<div class="sidebar-overlay" id="sidebarOverlay"></div>