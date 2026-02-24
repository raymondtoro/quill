@extends('layouts.app')

@section('title', $buku->judul . ' — Quill')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/details.css') }}">
<link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
@endpush

@section('content')


<div class="details-wrapper">
    <div class="details-card">

        {{-- TOP SECTION --}}
        <div class="top-section">
            {{-- LEFT --}}
            <div class="left">
                <img class="cover" src="{{ $buku->gambar ? asset('storage/'.$buku->gambar) : asset('images/placeholder.png') }}" alt="{{ $buku->judul }}">
                <div class="kategori">
                    <h5>Kategori</h5>
                    <div class="tags">
                        <span>{{ $buku->kategori->nama_kategori ?? 'Tidak Berkategori' }}</span>
                    </div>
                </div>
            </div>

            {{-- CENTER --}}
            <div class="center">
                <div class="title-row">
                    <div>
                        <h1>{{ $buku->judul }}</h1>
                        <p class="author">oleh {{ $buku->penulis }}</p>
                    </div>
                    <div class="rating-box">
                        @php $rating = round($buku->ulasan_avg_rating ?? 0, 1); @endphp
                        <div class="stars">
                            @for($i=1;$i<=5;$i++)
                                <i class="bx {{ $i <= floor($rating) ? 'bxs-star' : 'bx-star' }}"></i>
                            @endfor
                        </div>
                        <span>{{ $rating }} Rating</span>
                    </div>
                </div>

                <div class="stok">Stok : {{ $buku->stok ?? 0 }}</div>

                <h4>Deskripsi</h4>
                <p class="desc">{{ $buku->deskripsi ?? 'Belum ada deskripsi.' }}</p>

                {{-- ACTIONS --}}
                <div class="actions">
    @if($alreadyBorrowed)
        <button class="btn-disabled" disabled>
            Buku Sedang Dipinjam
        </button>
    @elseif($buku->stok > 0)
        <button class="btn-primary" id="openPinjamModal">
            <i class="bx bx-book"></i> Pinjam
        </button>
    @else
        <button class="btn-disabled" disabled>
            Stok Habis
        </button>
    @endif

    @if($isCollected)
        <button class="btn-disabled" disabled>Sudah di Koleksi</button>
    @else
        <button id="openCollectionModal" class="btn-outline">Tambah ke Koleksi</button>
    @endif
</div>

                {{-- DETAIL INFO --}}
                <div class="detail-info">
                    <div><p>ISBN</p><span>{{ $buku->isbn ?? '-' }}</span></div>
                    <div><p>Penerbit</p><span>{{ $buku->penerbit ?? '-' }}</span></div>
                    <div><p>Tahun Terbit</p><span>{{ $buku->tahun_terbit ?? '-' }}</span></div>
                    <div><p>Jumlah Halaman</p><span>{{ $buku->jumlah_halaman ?? '-' }} halaman</span></div>
                    <div><p>Bahasa</p><span>{{ $buku->bahasa ?? '-' }}</span></div>
                    <div>
                        <p>Ketersediaan</p>
                        @if($buku->stok > 0)
                            <span class="available"><i class="bx bx-check-circle"></i> Tersedia</span>
                        @else
                            <span class="unavailable"><i class="bx bx-x-circle"></i> Tidak tersedia</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ULASAN --}}
        <div class="review-section">
            <h2>Ulasan</h2>

            {{-- Input --}}
            @if(auth()->check())
                <form action="{{ route('ulasan.store', $buku->id) }}" method="POST" class="review-input">
                    @csrf
                    <img src="{{ auth()->user()->avatar
                        ? asset('storage/' . auth()->user()->avatar)
                        : asset('assets/default-avatar.png') }}" class="review-avatar">
                    <input type="hidden" name="rating" id="rating-value" required>
                    <div class="star-rating">
                        @for($i=1;$i<=5;$i++)
                            <i class="bx bx-star rate-star" data-value="{{ $i }}"></i>
                        @endfor
                    </div>
                    <input type="text" name="ulasan" placeholder="tambah komentar" required>
                    <button type="submit" class="send-btn"><i class="bx bx-send"></i></button>
                </form>
            @else
                <p class="empty">Login untuk menulis ulasan.</p>
            @endif

            {{-- Review List --}}
            <div class="review-grid">
                @forelse($buku->ulasan as $ulasan)
                    <div class="review-card">
                        <img class="review-avatar"
                            src="{{ $ulasan->user->avatar
                                ? asset('storage/' . $ulasan->user->avatar)
                            : asset('assets/default-avatar.png') }}" class="review-avatar">
                        <div class="review-body">
                            <div class="review-header">
                                <h4>{{ $ulasan->user->nama_lengkap }}</h4>
                                <div class="stars small">
                                    @for($i=1;$i<=5;$i++)
                                        <i class="bx {{ $i <= $ulasan->rating ? 'bxs-star' : 'bx-star' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text">{{ $ulasan->ulasan }}</p>
                        </div>
                    </div>
                @empty
                    <p class="empty">Belum ada ulasan.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- ---------------- MODALS ---------------- --}}

{{-- Pinjam Modal --}}
<div class="modal-overlay" id="pinjamModal">
    <div class="modal-box">
        <button class="close-btn" id="closePinjamModal"><i class="bx bx-x"></i></button>
        <div class="modal-header">
            <img src="{{ $buku->gambar ? asset('storage/'.$buku->gambar) : asset('images/placeholder.png') }}">
            <h3>{{ $buku->judul }}</h3>
            <p>oleh {{ $buku->penulis }}</p>
        </div>
        <h2>Formulir Peminjaman Buku</h2>
        <form id="pinjamForm" action="{{ route('buku.pinjam', $buku->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="text" value="{{ now()->translatedFormat('d F Y') }}" disabled>
                <input type="hidden" name="tanggal_pinjam" value="{{ now()->toDateString() }}">
            </div>
            <div class="form-group">
                <label>Durasi Pinjam</label>
                <select name="durasi" required>
                    <option value="7">7 Hari</option>
                    <option value="14">14 Hari</option>
                    <option value="30">30 Hari</option>
                </select>
            </div>
            <div class="note-box">
                <i class="bx bx-info-circle"></i>
                <span>Jika tidak dikembalikan tepat waktu, akan dikenakan denda sebesar Rp 5.000</span>
            </div>
            <button type="submit" class="btn-primary full">Pinjam</button>
        </form>
    </div>
</div>

{{-- ================= COLLECTION MODAL ================= --}}
<div class="modal-overlay" id="collectionModal">
    <div class="modal-box pinterest-style">

        {{-- HEADER --}}
        <div class="modal-header">
            <h2>Simpan</h2>
            <button class="close-btn" id="closeCollectionModal">
                <i class="bx bx-x"></i>
            </button>
        </div>

        {{-- SEARCH --}}
        <div class="search-box">
            <i class="bx bx-search"></i>
            <input type="text" placeholder="Cari koleksi...">
        </div>

        {{-- COLLECTION LIST --}}
        <div class="existing-collections">
            @forelse(auth()->user()->koleksi as $koleksi)
                <form method="POST"
                      class="add-to-collection-form"
                      data-collection-id="{{ $koleksi->id }}"
                      data-buku-id="{{ $buku->id }}"
                      onsubmit="return false;">
                    @csrf

                    <button type="submit" class="collection-item">

                        {{-- Thumbnails --}}
                        <div class="collection-preview">
                            @foreach($koleksi->books->take(4) as $item)
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     alt=""
                                     class="preview-img">
                            @endforeach
                        </div>

                        <div class="collection-info">
                            <span class="collection-title">
                                {{ $koleksi->title }}
                            </span>
                            <span class="collection-count">
                                {{ $koleksi->books->count() }} buku
                            </span>
                        </div>

                        <div class="collection-action">
                            <i class="bx bx-plus"></i>
                        </div>

                    </button>
                </form>
            @empty
                <p class="empty">Belum ada koleksi.</p>
            @endforelse
        </div>

        {{-- CREATE NEW --}}
        <div class="create-collection">

            <div class="create-toggle" id="showCreateInput">
                <i class="bx bx-plus"></i>
                Buat koleksi baru
            </div>

            <form id="createCollectionForm"
            data-buku-id="{{ $buku->id }}"
            method="POST"
            action="{{ route('user.collections.store') }}"
            class="create-form hidden">
                @csrf

                <input type="text"
                       name="title"
                       placeholder="Nama koleksi baru"
                       required>

                <button type="submit" class="circle-submit">
                    <i class="bx bx-plus"></i>
                </button>
            </form>

        </div>

    </div>
</div>
{{-- ================= KOLEKSI SUCCESS MODAL ================= --}}
<div class="modal-overlay" id="koleksiSuccessModal">
    <div class="modal-box">
        <h2>Berhasil 🎉</h2>
        <p>Koleksi berhasil dibuat dan buku ditambahkan!</p>
        <button class="btn-primary full" id="closeKoleksiSuccessModal">
            Tutup
        </button>
    </div>
</div>
{{-- Success Modal --}}
<div class="modal-overlay" id="successModal">
    <div class="modal-box success">
        <div class="success-icon"><i class="bx bx-check"></i></div>
        <h2>Peminjaman Berhasil</h2>
        <p>Buku berhasil dipinjam. Silakan ambil sesuai jadwal.</p>
        <button class="btn-primary full" id="closeSuccessModal">Oke</button>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/details-modals.js') }}"></script>
@endpush