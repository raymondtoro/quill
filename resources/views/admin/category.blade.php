@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

{{-- Page-specific CSS --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/category.css') }}">
@endpush

@section('content')
@php
$role = auth()->user()->role;
@endphp
<div class="page-header">
    <h1>Manajemen Kategori</h1>
    <p>Kelola kategori buku</p>
</div>

{{-- ACTION BAR --}}
<div class="actions">
    <div class="search-box">
        <i class="bx bx-search"></i>
        <input type="text" id="categorySearch" placeholder="Cari kategori...">
    </div>

    <button type="button" class="btn-primary" onclick="openCreateModal()">
        Tambah +
    </button>
</div>

{{-- CATEGORY TABLE --}}
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Banyak Buku</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($categories as $kategori)
            <tr>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>{{ $kategori->buku_count }}</td>
                <td class="actions-col">
                    <button type="button"
                        class="icon edit"
                        data-id="{{ $kategori->id }}"
                        data-nama="{{ $kategori->nama_kategori }}">
                        <i class="bx bx-edit"></i>
                    </button>

                    <button type="button"
                        class="icon delete"
                        data-id="{{ $kategori->id }}">
                        <i class="bx bx-trash"></i>
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="empty">Belum ada kategori</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- PAGINATION --}}
<div class="pagination">
    <button class="page-btn" 
            @if($categories->onFirstPage()) disabled @endif
            onclick="window.location='{{ $categories->previousPageUrl() }}'">
        <i class="bx bx-chevron-left"></i>
    </button>

    @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
        <button class="page-btn {{ $categories->currentPage() == $page ? 'active' : '' }}" 
                onclick="window.location='{{ $url }}'">
            {{ $page }}
        </button>
    @endforeach

    <button class="page-btn" 
            @if($categories->currentPage() == $categories->lastPage()) disabled @endif
            onclick="window.location='{{ $categories->nextPageUrl() }}'">
        <i class="bx bx-chevron-right"></i>
    </button>
</div>

{{-- MODALS --}}

{{-- CREATE --}}
<div class="modal" id="createModal">
    <div class="modal-box">
        <h3>Tambah Kategori</h3>
        <form action="{{ route($role.'.category.store') }}" method="POST">
            @csrf
            <input type="text" name="nama_kategori" placeholder="Nama kategori" required>
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT --}}
<div class="modal" id="editModal">
    <div class="modal-box">
        <h3>Edit Kategori</h3>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="nama_kategori" id="editNama" required>
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE --}}
<div class="modal" id="deleteModal">
    <div class="modal-box">
        <h3>Hapus Kategori?</h3>
        <p>Data ini akan dihapus permanen.</p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Page-specific JS --}}
@push('scripts')
<script>
    const BASE_CATEGORY_URL = "{{ url($role.'/category') }}";
</script>
<script src="{{ asset('js/kategori.js') }}"></script>
@endpush
