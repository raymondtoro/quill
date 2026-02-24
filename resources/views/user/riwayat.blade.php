@extends('layouts.app')

@section('title', 'Riwayat')

@push('styles')
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/user/riwayat.css') }}">
@endpush

@section('content')
<div class="riwayat-wrapper">

    <h1 class="page-title">Riwayat Pinjaman Anda</h1>

    {{-- ================= SUMMARY ================= --}}
    <div class="summary-row">
        <div class="summary-card">
            <div class="icon-box blue"><i class='bx bx-book'></i></div>
            <div>
                <h4>Semua</h4>
                <p>Semua buku</p>
            </div>
            <span class="count">{{ $total }}</span>
        </div>

        <div class="summary-card">
            <div class="icon-box orange"><i class='bx bx-time-five'></i></div>
            <div>
                <h4>Menunggu</h4>
                <p>Menunggu persetujuan</p>
            </div>
            <span class="count">{{ $pending }}</span>
        </div>

        <div class="summary-card">
            <div class="icon-box sky"><i class='bx bx-book-open'></i></div>
            <div>
                <h4>Dipinjam</h4>
                <p>Sedang dipinjam</p>
            </div>
            <span class="count">{{ $dipinjam }}</span>
        </div>

        <div class="summary-card">
            <div class="icon-box green"><i class='bx bx-check'></i></div>
            <div>
                <h4>Dikembalikan</h4>
                <p>Sudah dikembalikan</p>
            </div>
            <span class="count">{{ $dikembalikan }}</span>
        </div>
    </div>


    {{-- ================= LIST ================= --}}
    <div class="riwayat-box">
        <h3>Riwayat Buku yang Dipinjam</h3>
        <div class="riwayat-actions">
    <button class="btn-outline" onclick="openReturnModal()">
        <i class='bx bx-undo'></i>
        <span>Kembalikan</span>
    </button>
</div>

        @forelse($pinjaman as $item)
        <div class="book-item">

            <div class="book-left">

                <img class="cover"
                     src="{{ $item->buku->gambar 
                            ? asset('storage/'.$item->buku->gambar) 
                            : asset('images/placeholder.png') }}">

                <div class="book-info">
                    <h2>{{ $item->buku->judul }}</h2>
                    <p>{{ $item->buku->penulis }}</p>
                    <small>
                        Dipinjam {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d M Y') }}
                    </small>
                </div>

                {{-- STATUS --}}
@if($item->status == 'pending')
    <span class="badge pending">Pending</span>
@elseif($item->status == 'disetujui')
    <span class="badge dipinjam">Dipinjam</span>
@elseif($item->status == 'ditolak')
    <span class="badge rejected">Ditolak</span>
@elseif($item->status == 'dikembalikan')
    <span class="badge returned">Dikembalikan</span>
@else
    <span class="badge unknown">Unknown</span> {{-- optional fallback --}}
@endif

            </div>

            {{-- DROPDOWN --}}
            <div class="dropdown">
                <button class="dots">
                    <i class='bx bx-dots-vertical-rounded'></i>
                </button>

                <div class="dropdown-menu">

                    {{-- DETAIL --}}
                    <a href="#"
                       onclick="openDetailModal(
                            '{{ $item->buku->gambar ? asset('storage/'.$item->buku->gambar) : asset('images/placeholder.png') }}',
                            `{{ addslashes($item->buku->judul) }}`,
                            `{{ addslashes($item->buku->penulis) }}`,
                            '{{ $item->tanggal_peminjaman }}',
                            '{{ $item->tanggal_pengembalian }}',
                            '{{ $item->status }}'
                       )">
                        <i class='bx bx-detail'></i> Lihat Detail
                    </a>

                    {{-- QR --}}
                    <a href="#"
                       onclick="openQRModal(
                            '{{ $item->buku->gambar ? asset('storage/'.$item->buku->gambar) : asset('images/placeholder.png') }}',
                            '{{ $item->kode_unik ?? 'PINJAM-'.$item->id }}'
                       )">
                        <i class='bx bx-qr'></i> Kode QR
                    </a>

                </div>
            </div>

        </div>
        @empty
            <p class="empty">Belum ada riwayat peminjaman.</p>
        @endforelse
    </div>
</div>


{{-- ================= QR MODAL ================= --}}
<div class="modal-overlay" id="qrModal">
    <div class="modal-card">

        <button class="modal-close" onclick="closeModal('qrModal')">
            <i class='bx bx-x'></i>
        </button>

        <img id="qrBookImage" class="modal-book-cover">
        <h2>Scan Kode QR</h2>
        <p class="modal-sub">Scan untuk melanjutkan tahap berikutnya</p>

        <img id="qrImage" class="qr-img">

        <p class="manual-text">Atau ketik secara manual</p>
        <input type="text" id="manualCode" class="manual-input" readonly>

        <button class="btn-orange" onclick="closeModal('qrModal')">
            Selesai
        </button>
    </div>
</div>


{{-- ================= DETAIL MODAL ================= --}}
<div class="modal-overlay" id="detailModal">
    <div class="modal-card detail-card">

        <button class="modal-close" onclick="closeModal('detailModal')">
            <i class='bx bx-x'></i>
        </button>

        <div id="pdfContent">

            <div class="detail-cover-wrapper">
                <img id="detailBookImage" class="modal-book-cover">
            </div>

            <h3 id="detailBookTitle" class="detail-book-title"></h3>
            <p id="detailBookAuthor" class="detail-author"></p>

            <h2 class="detail-heading">Bukti Peminjaman Buku</h2>

            <div class="detail-info">

                <div class="detail-row">
                    <span>Nama Peminjam</span>
                    <strong>{{ auth()->user()->nama_lengkap }}</strong>
                </div>

                <div class="detail-row">
                    <span>Judul Buku</span>
                    <strong id="detailJudul"></strong>
                </div>

                <div class="detail-row">
                    <span>Tanggal Pinjam</span>
                    <strong id="detailTanggalPinjam"></strong>
                </div>

                <div class="detail-row">
                    <span>Tanggal Kembali</span>
                    <strong id="detailTanggalKembali"></strong>
                </div>

                <div class="detail-row">
                    <span>Durasi</span>
                    <strong id="detailDurasi"></strong>
                </div>

            </div>

            <div class="divider"></div>

            <div class="detail-status-row">
                <span>Status</span>
                <span id="detailStatus" class="badge"></span>
            </div>

        </div>

        <button onclick="downloadPDF()" class="btn-download">
            <i class='bx bx-download'></i> Download PDF
        </button>

    </div>
</div>
{{-- ================= RETURN MODAL ================= --}}
<div class="modal-overlay" id="returnModal">
    <div class="modal-card return-modal">

        <button class="modal-close" onclick="closeModal('returnModal')">
            <i class='bx bx-x'></i>
        </button>

        <h2>Pilih Buku untuk Dikembalikan</h2>
        <p class="modal-sub">
            Hanya buku dengan status <b>Dipinjam</b>
        </p>

        <div class="return-list">

            @forelse($pinjaman->where('status', 'disetujui') as $item)
                <div class="return-card">

                    <!-- LEFT -->
                    <div class="return-left">
                        <img
                            src="{{ $item->buku->gambar
                                ? asset('storage/'.$item->buku->gambar)
                                : asset('images/placeholder.png') }}"
                            class="return-cover"
                            alt="{{ $item->buku->judul }}"
                        >

                        <div class="return-info">
                            <h4>{{ $item->buku->judul }}</h4>
                            <p>{{ $item->buku->penulis }}</p>
                            <small>
                                Dipinjam
                                {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d M Y') }}
                            </small>
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <form method="POST" action="{{ route('pinjaman.kembali', $item->id) }}">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn-return">
                                Kembalikan
                            </button>
                        </form>

                </div>
            @empty
                <p class="empty">Tidak ada buku yang sedang dipinjam.</p>
            @endforelse

        </div>
    </div>
</div>
{{-- ================= JAVASCRIPT ================= --}}
@push('scripts')
<script src="{{ asset('js/riwayat.js') }}"></script>
@endpush

@endsection