@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

@php
    $role = auth()->user()->role;
@endphp

<div class="users-page">

  <div class="page-header">
    <h2>Manajemen Pengguna</h2>
    <p>Kelola akun pengguna dan petugas</p>
  </div>

  <div class="users-card">

    <div class="users-toolbar">
  <div class="search-box">
    <i class='bx bx-search'></i>
    <input type="text" id="userSearch" placeholder="Cari nama atau email...">
  </div>

  <div class="sort-dropdown">
    <button class="sort-btn" id="sortToggle">
      <i class='bx bx-sort-alt-2'></i> Urutkan
    </button>

    <div class="sort-menu" id="sortMenu">
      <div data-role="all">Semua</div>
      <div data-role="admin">Admin</div>
      <div data-role="petugas">Petugas</div>
      <div data-role="user">User</div>
    </div>
  </div>
</div>
    <table class="users-table">
      <thead>
          <th>Nama</th>
          <th>Email</th>
          <th>Role</th>
          <th>Tgl Daftar</th>
          <th>Aksi</th>
        </tr>
      </thead>

      <tbody>
        @foreach ($users as $user)
        <tr class="user-row" data-role="{{ $user->role }}">
          <td class="user-name">
          {{ $user->username ?: ucfirst(strtok($user->email, '@')) }}
        </td>

        <td class="user-email">{{ $user->email }}</td>

          <td>
            <span class="role-badge {{ $user->role }}">
              {{ ucfirst($user->role) }}
            </span>
          </td>

          <td>{{ $user->created_at->format('d M Y') }}</td>

          <td class="actions">
            @if($role === 'admin')
                <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#editRole{{ $user->id }}">
                    <i class='bx bx-pencil'></i>
                </button>

                <button class="icon-btn danger" data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}">
                    <i class='bx bx-trash'></i>
                </button>
            @else
                <span class="text-muted">
                    <i class='bx bx-lock'></i>
                </span>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div class="pagination-wrapper">
      {{ $users->links() }}
    </div>

  </div>
</div>

{{-- MODALS ONLY FOR ADMIN --}}
@if($role === 'admin')
@foreach ($users as $user)

<div class="modal fade" id="editRole{{ $user->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modal-modern">
      <form method="POST" action="{{ route('admin.users.updateRole', $user) }}">
        @csrf
        @method('PUT')

        <div class="modal-header">
          <h5>Ubah Role</h5>
        </div>

        <div class="modal-body">
          <label>Nama</label>
          <input value="{{ $user->username ?: strtok($user->email, '@') }}" disabled>

          <label>Email</label>
          <input value="{{ $user->email }}" disabled>

          <label>Role</label>
          <select name="role">
            <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
            <option value="petugas" {{ $user->role=='petugas'?'selected':'' }}>Petugas</option>
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
          </select>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
          <button class="btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteUser{{ $user->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modal-modern text-center">
      <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
        @csrf
        @method('DELETE')

        <div class="modal-body">
          <h5>Hapus Pengguna?</h5>
          <p>{{ $user->email }} akan dihapus permanen.</p>

          <div class="modal-actions">
            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
            <button class="btn-danger">Hapus</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endforeach
@endif
<script>
const searchInput = document.getElementById('userSearch');
const users = document.querySelectorAll('.user-row');

let currentRole = "all";

/* ---------- SEARCH ---------- */
searchInput.addEventListener('input', () => {
  filterUsers();
});

/* ---------- DROPDOWN ---------- */
const sortToggle = document.getElementById('sortToggle');
const sortMenu = document.getElementById('sortMenu');

sortToggle.addEventListener('click', () => {
  sortMenu.style.display = sortMenu.style.display === 'block' ? 'none' : 'block';
});

document.querySelectorAll('#sortMenu div').forEach(item => {
  item.addEventListener('click', () => {
    currentRole = item.dataset.role;
    sortMenu.style.display = 'none';
    filterUsers();
  });
});

/* ---------- FILTER FUNCTION ---------- */
function filterUsers() {
  const search = searchInput.value.toLowerCase();

  users.forEach(user => {
    const name = user.querySelector('.user-name').textContent.toLowerCase();
    const email = user.querySelector('.user-email').textContent.toLowerCase();
    const role = user.dataset.role;

    const matchSearch = name.includes(search) || email.includes(search);
    const matchRole = currentRole === "all" || role === currentRole;

    user.style.display = (matchSearch && matchRole) ? "" : "none";
  });
}

/* ---------- CLOSE DROPDOWN OUTSIDE CLICK ---------- */
document.addEventListener('click', e => {
  if (!sortToggle.contains(e.target) && !sortMenu.contains(e.target)) {
    sortMenu.style.display = 'none';
  }
});
</script>

@endsection