<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | Quill</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- CSS --}}
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    {{-- Custom styles --}}
    <link rel="stylesheet" href="{{ asset('css/admin/create.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partials/sidebar.css') }}">
</head>
<body>

<div class="admin-layout">
    @php
    $role = auth()->user()->role;
@endphp

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Content --}}
    <main class="content">

        <header class="page-header">
            <h1>Tambah Buku</h1>
        </header>


        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="toast success" id="toast">
        {{ session('success') }}
    </div>
@endif


        <form action="{{ route($role.'.books.store') }}"
      method="POST"
      enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                {{-- LEFT : Image --}}
                <div class="card">
                    <h3>Foto Buku</h3>

                    <div class="image-preview" id="preview">
    <span id="previewPlaceholder">Gambar</span>
    <img id="previewImg" alt="Preview Buku">
</div>

<label class="upload-box">
    <input
        type="file"
        name="gambar"
        accept="image/*"
        onchange="previewImage(event)"
        hidden
    >
    <div>
        <strong>Klik untuk mengunggah gambar</strong>
        <p>PNG, JPG (Max 10MB)</p>
    </div>
</label>

                </div>

                {{-- RIGHT : Details --}}
                <div class="card">
    <h3>Detail Buku</h3>

    <div class="form-group">
        <label>Nama Buku</label>
        <input type="text" name="judul" required>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Pengarang</label>
            <input type="text" name="penulis" required>
        </div>

        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="number"
                   name="tahun_terbit"
                   min="1000"
                   max="{{ date('Y') }}">
        </div>
    </div>

    {{-- NEW ROW --}}
    <div class="form-row">
        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn">
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit">
        </div>
    </div>

    {{-- NEW ROW --}}
    <div class="form-row">
        <div class="form-group">
            <label>Jumlah Halaman</label>
            <input type="number" name="jumlah_halaman" min="1">
        </div>

        <div class="form-group">
            <label>Bahasa</label>
            <input type="text" name="bahasa">
        </div>
    </div>

    {{-- STOCK --}}
    <div class="form-group">
        <label>Stok Buku</label>
        <input type="number" name="stok" min="0" value="0">
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4"></textarea>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
</div>


            </div>

            <div class="submit-area">
                <button type="submit" class="btn-primary">
                    <i class="bx bx-upload"></i> 
                    Simpan Buku
                </button>
            </div>

        </form>

    </main>
</div>

{{-- Image preview JS --}}
<script>
function previewImage(event) {
    const input = event.target;
    const img = document.getElementById('previewImg');
    const placeholder = document.getElementById('previewPlaceholder');

    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = function (e) {
        img.src = e.target.result;
        img.style.display = 'block';
        placeholder.style.display = 'none';
    };

    reader.readAsDataURL(file);
}

</script>
<script src="{{ asset('js/sidebar.js') }}"></script>

</body>
</html>
