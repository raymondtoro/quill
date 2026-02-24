@extends('layouts.app')

@section('title', 'Koleksi ku — Quill')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/collections.css') }}">
<link rel="stylesheet" href="{{ asset('css/partials/navbar.css') }}">
@endpush

@section('content')
<section class="collections">

    <div class="collections-header">
        <div class="header-left">
            <h1>Koleksiku</h1>
            <p>Kelola semua koleksimu di sini</p>
        </div>

        <button id="openModal" class="btn-add">
            <i class='bx bx-plus'></i>
            Buat Koleksi
        </button>
    </div>

    <div class="collection-grid">

@forelse($collections as $collection)

    <div class="collection-card-wrapper">

        <!-- CARD (clickable) -->
        <a href="{{ route('user.collections.show', $collection->id) }}" 
           class="collection-card">

            <div class="collection-cover">
                @forelse($collection->books as $book)
                    <img src="{{ asset('storage/'.$book->gambar) }}" 
                         alt="{{ $book->judul }}">
                @empty
                    <img src="{{ asset('assets/default-book.png') }}" 
                         alt="No books">
                @endforelse
            </div>

            <div class="collection-info">
                <h4>{{ $collection->title }}</h4>
                <span>{{ $collection->books_count }} books</span>
            </div>

        </a>

        <!-- 3 DOT MENU -->
        <div class="card-menu">
            <button class="menu-toggle">
                <i class='bx bx-dots-vertical-rounded'></i>
            </button>

            <div class="menu-dropdown">
                <form method="POST"
                      action="{{ route('user.collections.destroy', $collection->id) }}"
                      onsubmit="return confirm('Hapus koleksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="delete-btn" 
        onclick="openDeleteModal('{{ route('user.collections.destroy', $collection->id) }}')">
    Hapus Koleksi
</button>
                </form>
            </div>
        </div>

    </div>

@empty
    <div class="empty-state">
        <p>Kamu belum memiliki koleksi.</p>
    </div>
@endforelse


</div>

</section>


<!-- Modal -->
<div id="collectionModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Buat Koleksi Baru</h3>

        <form action="{{ route('user.collections.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Nama Koleksi" required>
            <button type="submit" class="btn-submit">
                Buat Koleksi
            </button>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <h3>Hapus Koleksi?</h3>
        <p>Apakah kamu yakin ingin menghapus koleksi ini? Tindakan ini tidak bisa dibatalkan.</p>
        <div class="modal-actions">
            <button id="cancelDelete" class="btn btn-secondary">Batal</button>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('collectionModal');
    const openBtn = document.getElementById('openModal');
    const closeBtn = document.querySelector('.close');

    openBtn.addEventListener('click', function () {
        modal.style.display = 'flex';
    });

    closeBtn.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

});
document.querySelectorAll('.menu-toggle').forEach(button => {
    button.addEventListener('click', function (e) {
        e.stopPropagation();

        document.querySelectorAll('.menu-dropdown')
            .forEach(drop => drop.classList.remove('active'));

        this.nextElementSibling.classList.toggle('active');
    });
});

document.addEventListener('click', function () {
    document.querySelectorAll('.menu-dropdown')
        .forEach(drop => drop.classList.remove('active'));
});
function openDeleteModal(actionUrl) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');

    form.action = actionUrl;   // set the correct form action
    modal.style.display = 'flex';  // show modal
}

// Close modal
document.getElementById('cancelDelete').addEventListener('click', () => {
    document.getElementById('deleteModal').style.display = 'none';
});

// Close when clicking outside modal content
window.addEventListener('click', (e) => {
    const modal = document.getElementById('deleteModal');
    if (e.target === modal) {
        modal.style.display = 'none';
    }
});
</script>
@endpush

@endsection