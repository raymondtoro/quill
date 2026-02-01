<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/admin/dashboard.css">
    <link rel="stylesheet" href="/css/partials/sidebar.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Dashboard Admin</title>
</head>
<body>

@include('partials.sidebar')

<div class="dashboard">

    {{-- Header --}}
    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <div class="header-right">
            <button class="icon-btn">🔔</button>
            <img src="https://i.pravatar.cc/40" class="avatar">
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="stats-grid">

        <div class="stat-card primary">
            <p>Total Buku</p>
            <h2>{{ $totalBuku }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Petugas</p>
            <h2>{{ $totalPetugas }}</h2>
        </div>

        <div class="stat-card">
            <p>Sedang Dipinjam</p>
            <h2>{{ $sedangDipinjam }}</h2>
        </div>

        <div class="stat-card danger">
            <p>Menunggu Approval</p>
            <h2>{{ $menungguApproval }}</h2>
        </div>

    </div>

    {{-- Content Row --}}
    <div class="content-grid">

        {{-- Tabel Menunggu Approval --}}
        <div class="card full">
            <div class="card-header">
                <h3>Permintaan Peminjaman Menunggu Persetujuan</h3>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingList as $p)
                        <tr>
                            <td>{{ $p->nama_lengkap }}</td>
                            <td>{{ $p->judul }}</td>
                            <td>{{ $p->tanggal_peminjaman }}</td>
                            <td>
                                <span class="badge pending">Pending</span>
                            </td>
                            <td class="aksi">

                                <form action="{{ route('admin.pinjaman.approve', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn-approve" onclick="return confirm('Setujui peminjaman ini?')">
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('admin.pinjaman.decline', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn-decline" onclick="return confirm('Tolak peminjaman ini?')">
                                        Tolak
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="{{ asset('js/sidebar.js') }}"></script>
</body>
</html>
