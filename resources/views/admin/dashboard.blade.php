@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('content')

{{-- Header --}}
<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p class="welcome-text">
    Selamat datang, 
    <strong>{{ ucfirst(auth()->user()->role) }}</strong>
</p>
    </div>
    <div class="header-right">
        @php
            $unreadCount = auth()->user()->unreadNotifications->count();
        @endphp

        <div class="notif-wrapper">
            <button class="icon-btn" id="adminNotifToggle">
                <i class='bx bx-bell'></i>

                @if($unreadCount > 0)
                    <span class="notif-badge">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </button>

            {{-- DROPDOWN --}}
            <div class="notif-dropdown" id="adminNotifDropdown">
                <div class="notif-card">
                    @forelse(auth()->user()->notifications->take(5) as $notif)
                        <div class="notif-item {{ $notif->read_at ? '' : 'unread' }}">

                            <img
                                src="{{ $notif->data['avatar']
                                        ? asset('storage/'.$notif->data['avatar'])
                                        : asset('assets/default-avatar.png') }}"
                                class="notif-avatar"
                            >

                            <div class="notif-content">
                                <div class="notif-name">
                                    {{ $notif->data['nama_user'] ?? 'User' }}
                                </div>

                                <div class="notif-role">Pengguna</div>

                                <div class="notif-text">
                                    {{ $notif->data['message'] ?? 'Pengembalian buku' }}
                                </div>

                                <div class="notif-time">
                                    {{ $notif->created_at->diffForHumans() }}
                                </div>
                            </div>

                            <i class='bx bx-undo notif-icon success'></i>
                        </div>
                    @empty
                        <p class="notif-empty">Tidak ada notifikasi</p>
                    @endforelse
                </div>
            </div>
        </div>

       @php
    $user = auth()->user()->fresh(); // get fresh data from DB
    $hasAvatar = $user->avatar && trim($user->avatar) !== '';
@endphp

<a href="{{ route($user->role . '.profile') }}" class="avatar-link">
    @if($hasAvatar)
        <img src="{{ asset('storage/' . $user->avatar) }}" class="avatar" alt="Avatar">
    @else
        <img src="{{ asset('assets/default.png') }}" class="avatar" alt="Avatar">
        {{-- OR, if you prefer initials instead of default image:
        <div class="avatar avatar-fallback">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        --}}
    @endif
</a>
    </div>
</div>


{{-- Stat Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class='bx bx-book'></i></div>
        <p>Total Buku</p>
        <h2>{{ $totalBuku }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class='bx bx-user'></i></div>
        <p>Total Petugas</p>
        <h2>{{ $totalPetugas }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class='bx bx-time-five'></i></div>
        <p>Sedang Dipinjam</p>
        <h2>{{ $sedangDipinjam }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class='bx bx-error-circle'></i></div>
        <p>Menunggu Approval</p>
        <h2>{{ $menungguApproval }}</h2>
    </div>
</div>


{{-- Content --}}
<div class="content-grid">
    <div class="card full">

        <div class="card-header">
            <h3>Riwayat Peminjaman Pengguna</h3>

            <div>
    <!-- Download button -->
    <button id="downloadAllBtn" class="btn-download">
        <i class='bx bx-download'></i> Download PDF
    </button>

    <p id="status" style="margin-top:10px"></p>
</div>
        </div>

<div id="pdfContentAll">
        <table class="table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th class="aksi-col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $p)
                    <tr>
                        <td>{{ $p->user->nama_lengkap }}</td>
                        <td>{{ $p->buku->judul }}</td>

                        <td>{{ $p->tanggal_peminjaman?->format('d M Y') }}</td>

                        <td>
                            {{ $p->tanggal_kembali
                                ? $p->tanggal_kembali->format('d M Y')
                                : '—' }}
                        </td>

                        <td>
    <span class="badge 
        @if($p->status === 'pending') pending
        @elseif($p->status === 'disetujui') success
        @elseif($p->status === 'dikembalikan') info
        @elseif($p->status === 'ditolak') reject
        @endif
    ">
        {{ ucfirst($p->status) }}
    </span>

    @if($p->is_overdue)
        <span class="badge danger">Terlambat</span>
    @endif
</td>

                       <td class="action-cell">
    <button type="button"
    class="btn-action btn-bukti"
    onclick="openAdminDetailModal(
        '{{ $p->buku->gambar ? asset('storage/'.$p->buku->gambar) : asset('images/placeholder.png') }}',
        `{{ addslashes($p->buku->judul) }}`,
        `{{ addslashes($p->buku->penulis) }}`,
        `{{ addslashes($p->user->nama_lengkap) }}`,
        '{{ $p->tanggal_peminjaman?->toDateString() }}',
        '{{ $p->tanggal_pengembalian?->toDateString() ?? '' }}',
        '{{ trim($p->status) }}'
    )">
    <i class="bx bx-show"></i> Lihat Bukti
</button>

    <button class="btn-action btn-qr" onclick="openAdminQRModal()">
    <i class="bx bx-qr-scan"></i> Scan QR
</button>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Tidak ada riwayat
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
</div>

        {{-- Pagination --}}
        @if ($riwayat->lastPage() > 1)
        <div class="pagination">
            <button class="page-btn"
                @if($riwayat->onFirstPage()) disabled @endif
                onclick="window.location='{{ $riwayat->previousPageUrl() }}'">
                <i class="bx bx-chevron-left"></i>
            </button>

            @foreach ($riwayat->getUrlRange(1, $riwayat->lastPage()) as $page => $url)
                <button class="page-btn {{ $riwayat->currentPage() == $page ? 'active' : '' }}"
                    onclick="window.location='{{ $url }}'">
                    {{ $page }}
                </button>
            @endforeach

            <button class="page-btn"
                @if($riwayat->currentPage() == $riwayat->lastPage()) disabled @endif
                onclick="window.location='{{ $riwayat->nextPageUrl() }}'">
                <i class="bx bx-chevron-right"></i>
            </button>
        </div>
        @endif

    </div>
</div>
{{-- DETAIL MODAL ADMIN --}}
<div class="modal-overlay" id="adminDetailModal">
    <div class="modal-card detail-card">

       <button class="modal-close" onclick="closeAdminDetailModal()">
            <i class='bx bx-x'></i>
        </button>

        <div id="adminPdfContent">

            <div class="detail-cover-wrapper">
                <img id="adminDetailBookImage" class="modal-book-cover">
            </div>

            <h3 id="adminDetailBookTitle" class="detail-book-title"></h3>
            <p id="adminDetailBookAuthor" class="detail-author"></p>

            <h2 class="detail-heading">Bukti Peminjaman Buku</h2>

            <div class="detail-info">

                <div class="detail-row">
                    <span>Nama Peminjam</span>
                    <strong id="adminDetailNama"></strong>
                </div>

                <div class="detail-row">
                    <span>Judul Buku</span>
                    <strong id="adminDetailJudul"></strong>
                </div>

                <div class="detail-row">
                    <span>Tanggal Pinjam</span>
                    <strong id="adminDetailTanggalPinjam"></strong>
                </div>

                <div class="detail-row">
                    <span>Tanggal Kembali</span>
                    <strong id="adminDetailTanggalKembali"></strong>
                </div>

                <div class="detail-row">
                    <span>Durasi</span>
                    <strong id="adminDetailDurasi"></strong>
                </div>

            </div>

            <div class="divider"></div>

            <div class="detail-status-row">
                <span>Status</span>
                <span id="adminDetailStatus" class="badge"></span>
            </div>

        </div>

        <button onclick="downloadPDF()" class="btn-download">
            <i class='bx bx-download'></i> Download PDF
        </button>

    </div>
</div>
{{-- QR Scan Modal --}}
<div class="modal-overlay" id="adminQRModal">
    <div class="modal-card qr-card">

        <button class="modal-close" onclick="closeAdminQRModal()">
            <i class='bx bx-x'></i>
        </button>

        <h2>Scan QR / Masukkan Kode</h2>

        <div class="qr-form">
            <div class="form-row">
                <label for="qrInput">QR Code</label>
                <input type="text" id="qrInput" placeholder="Masukkan QR code di sini">
            </div>

            <div class="form-row">
                <label for="kodeInput">Kode</label>
                <input type="text" id="kodeInput" placeholder="Masukkan kode di sini">
            </div>

            <button class="btn-submit" onclick="submitQRCode()">
                <i class='bx bx-check'></i> Submit
            </button>
        </div>

    </div>
</div>
{{-- Success Modal --}}
<div class="modal-overlay" id="successModal">
    <div class="modal-box success">
        <div class="success-icon"><i class="bx bx-check"></i></div>
        <h2>Input Kode Berhasil</h2>
        <p>Kode berhasil discan. Silakan berikan buku.</p>
        <button class="btn-primary" id="closeSuccessModal">Oke</button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const bell = document.getElementById("adminNotifToggle");
    const dropdown = document.getElementById("adminNotifDropdown");
    const badge = document.querySelector(".notif-badge");

    bell?.addEventListener("click", () => {
        dropdown.classList.toggle("active");

        fetch("{{ route(auth()->user()->role . '.notifications.read') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            }
        }).then(() => {
            if (badge) badge.remove();
        });
    });
});
window.openAdminDetailModal = function(image, judul, penulis, nama, pinjam, kembali, status) {
    const modal = document.getElementById('adminDetailModal');
    modal.classList.add('active');

    document.getElementById('adminDetailBookImage').src = image;
    document.getElementById('adminDetailBookTitle').innerText = judul;
    document.getElementById('adminDetailBookAuthor').innerText = penulis;
    document.getElementById('adminDetailNama').innerText = nama;
    document.getElementById('adminDetailJudul').innerText = judul;

    document.getElementById('adminDetailTanggalPinjam').innerText = formatDate(pinjam);
    document.getElementById('adminDetailTanggalKembali').innerText = kembali ? formatDate(kembali) : "-";

    const start = new Date(pinjam);
    const end = kembali ? new Date(kembali) : new Date();
    document.getElementById('adminDetailDurasi').innerText = Math.ceil(Math.abs(end - start)/(1000*60*60*24)) + " Hari";

    const badge = document.getElementById('adminDetailStatus');
    badge.className = 'badge';
    const map = {
        pending: { class: 'pending', text: 'Pending' },
        disetujui: { class: 'dipinjam', text: 'Dipinjam' },
        ditolak: { class: 'rejected', text: 'Ditolak' },
        dikembalikan: { class: 'returned', text: 'Dikembalikan' }
    };
    const info = map[status] || { class: 'unknown', text: 'Unknown' };
    badge.classList.add(info.class);
    badge.innerText = info.text;
};
window.closeAdminDetailModal = function() {
    const modal = document.getElementById('adminDetailModal');
    if(modal) modal.classList.remove('active');
};
function formatDate(dateStr) {
    if (!dateStr) return "-"; // handle null/empty
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}
// ===== QR MODAL =====
window.openAdminQRModal = function() {
    document.getElementById('adminQRModal').classList.add('active');
};

window.closeAdminQRModal = function() {
    document.getElementById('adminQRModal').classList.remove('active');
};

// ===== SUCCESS MODAL =====
window.openSuccessModal = function() {
    document.getElementById('successModal').classList.add('active');
};

window.closeSuccessModal = function() {
    document.getElementById('successModal').classList.remove('active');
};

// Close button for success modal
document.getElementById('closeSuccessModal').addEventListener('click', () => {
    closeSuccessModal();
});

// ===== SUBMIT QR =====
window.submitQRCode = function() {
    const qr = document.getElementById('qrInput').value.trim();
    const kode = document.getElementById('kodeInput').value.trim();

    if (!qr && !kode) {
        alert("Masukkan QR code atau kode!");
        return;
    }

    // Close QR modal
    closeAdminQRModal();

    // Optional: simulate server action
    console.log("QR submitted:", qr, "Kode:", kode);

    // Show success modal
    openSuccessModal();

    // Clear inputs
    document.getElementById('qrInput').value = '';
    document.getElementById('kodeInput').value = '';
};
document.getElementById('downloadAllBtn').addEventListener('click', downloadAllPDF);

function downloadAllPDF(){

    const content = document.getElementById('pdfContentAll').innerHTML;

    const win = window.open('', '', 'width=1000,height=800');

    win.document.write(`
        <html>
        <head>
            <title>Riwayat Peminjaman</title>
            <style>
                body{font-family:Arial;padding:40px;}
                h2{text-align:center;margin-bottom:20px;}

                table{
                    width:100%;
                    border-collapse:collapse;
                }

                th, td{
                    border:1px solid #ccc;
                    padding:8px;
                    text-align:left;
                    font-size:12px;
                }

                th{
                    background:#f2f2f2;
                }
                    /* 🔴 hide aksi column */
                .aksi-col,
                .action-cell{
                    display:none;
                }
            </style>
        </head>
        <body>${content}</body>
        </html>
    `);

    win.document.close();
    win.focus();
    win.print();
}
/* DOWNLOAD PDF */
function downloadPDF(){

    const el = document.getElementById('adminPdfContent'); // ✅ correct id
    if(!el){
        alert("PDF content not found");
        return;
    }

    const win = window.open('', '', 'width=900,height=700');
    if(!win){
        alert("Popup blocked. Allow popups.");
        return;
    }

    const content = el.innerHTML;

    win.document.write(`
        <html>
        <head>
            <title>Bukti Peminjaman</title>
            <style>
                body{font-family:Arial;padding:40px;}
                h2{text-align:center;}
                .detail-row{
                    display:flex;
                    justify-content:space-between;
                    margin-bottom:12px;
                }
                .badge{
                    padding:6px 12px;
                    border-radius:20px;
                    font-size:12px;
                }
            </style>
        </head>
        <body>${content}</body>
        </html>
    `);

    win.document.close();
    win.focus();
    win.print();
}
</script>

@endsection