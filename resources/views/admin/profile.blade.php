@extends('layouts.admin')

@section('title', 'Profil Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/profile.css') }}">
@endpush

@section('content')

@php $admin = auth()->user(); @endphp

<div class="profile-page">

    <!-- Back link -->
    <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="back-link">← Kembali</a>

    <div class="profile-card">

        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-info">
                <label class="avatar editable">
                    <img id="avatarPreview"
                         src="{{ $admin->avatar ? asset('storage/' . $admin->avatar) : asset('assets/default.png') }}"
                         alt="Avatar">
                    <span class="status-dot"></span>
                    <input type="file" hidden id="avatarInput" name="avatar">
                </label>

                <div>
                    <h2>{{ $admin->nama_lengkap }}</h2>
                    <p>{{ $admin->email }}</p>
                </div>
            </div>

            <div class="profile-actions">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" class="btn-logout" id="logoutBtn">Log out</button>
                </form>
            </div>
        </div>

        <!-- Profile Meta -->
        <div class="profile-meta">
            <div>
                <span>First joined</span>
                <strong>{{ $admin->created_at->format('d M Y') }}</strong>
            </div>
            <div>
                <span>Role</span>
                <strong>{{ ucfirst($admin->role) }}</strong>
            </div>
        </div>

        <hr>

        <!-- Info Card -->
        <div class="info-card">
            <h3>Info Pribadi</h3>
            <button class="edit-btn" id="editBtn">Edit</button>

            <div class="info-grid">
                <div class="info-item">
                    <span>Username</span>
                    <div id="usernameField" contenteditable="false">{{ $admin->username }}</div>
                </div>
                <div class="info-item">
                    <span>Nama Lengkap</span>
                    <div id="namaLengkapField" contenteditable="false">{{ $admin->nama_lengkap ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <span>Email</span>
                    <div id="emailField" contenteditable="false">{{ $admin->email }}</div>
                </div>
            </div>

            <div class="form-actions" id="profileActions" style="display:none;">
                <button class="btn-outline" id="cancelBtn">Batal</button>
                <button class="btn-primary" id="saveBtn">Simpan Perubahan</button>
            </div>
        </div>

        <!-- Alamat -->
        <div class="alamat-card" style="padding:24px;">
            <h3>Alamat</h3>
            <div style="display:flex;gap:8px;">
                <input type="text" id="alamatInput" value="{{ $admin->alamat }}"
                       style="flex:1;padding:10px 12px;border-radius:8px;border:1px solid #e5e7eb;">
                <button class="btn-primary" id="alamatSaveBtn" style="display:none;">Simpan Alamat</button>
            </div>
        </div>

    </div>
</div>

<div id="toast" class="toast"></div>

<!-- Logout Modal -->
<div class="modal" id="logoutModal">
    <div class="modal-content logout-warning slide-up">
        <h3>Konfirmasi Logout</h3>
        <p>Apakah Anda yakin ingin keluar dari akun?</p>
        <div class="modal-actions">
            <button onclick="closeModal('logoutModal')" class="btn-cancel">Batal</button>
            <button onclick="document.querySelector('#logoutBtn').closest('form').submit()" class="btn-logout">Logout</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    const showToast = (msg, type="success") => {
        const toast = document.getElementById("toast");
        toast.textContent = msg;
        toast.className = `toast toast-${type}`;
        toast.style.display = "block";
        setTimeout(() => toast.style.display="none", 3000);
    };

    // Elements
    const editBtn = document.getElementById("editBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const saveBtn = document.getElementById("saveBtn");
    const profileActions = document.getElementById("profileActions");

    const fields = {
        username: document.getElementById("usernameField"),
        nama_lengkap: document.getElementById("namaLengkapField"),
        email: document.getElementById("emailField")
    };

    // Enable editing
    editBtn.addEventListener("click", () => {
        Object.values(fields).forEach(f => f.contentEditable="true");
        editBtn.style.display="none";
        profileActions.style.display="flex";
    });

    // Cancel editing
    cancelBtn.addEventListener("click", () => {
        Object.values(fields).forEach(f => f.contentEditable="false");
        editBtn.style.display="inline-block";
        profileActions.style.display="none";
        fields.username.innerText = "{{ $admin->username }}";
        fields.nama_lengkap.innerText = "{{ $admin->nama_lengkap }}";
        fields.email.innerText = "{{ $admin->email }}";
    });

    // Save changes
    saveBtn.addEventListener("click", () => {
        fetch("{{ route(auth()->user()->role . '.profile.update') }}", {
            method:"PUT",
            headers:{
                "Content-Type":"application/json",
                "Accept":"application/json",
                "X-CSRF-TOKEN":"{{ csrf_token() }}"
            },
            body: JSON.stringify({
                username: fields.username.innerText.trim(),
                nama_lengkap: fields.nama_lengkap.innerText.trim(),
                email: fields.email.innerText.trim()
            })
        })
        .then(res => res.json())
        .then(data => {
            showToast(data.message || "Profil berhasil diperbarui!", "success");
            Object.values(fields).forEach(f => f.contentEditable="false");
            editBtn.style.display="inline-block";
            profileActions.style.display="none";
        })
        .catch(() => showToast("Perubahan gagal!", "error"));
    });

    // Alamat
    const alamatInput = document.getElementById("alamatInput");
    const alamatSaveBtn = document.getElementById("alamatSaveBtn");

    alamatInput.addEventListener("focus", () => alamatSaveBtn.style.display="inline-block");
    alamatSaveBtn.addEventListener("click", () => {
        fetch("{{ route(auth()->user()->role . '.profile.update') }}", {
            method:"PUT",
            headers:{
                "Content-Type":"application/json",
                "Accept":"application/json",
                "X-CSRF-TOKEN":"{{ csrf_token() }}"
            },
            body: JSON.stringify({ alamat: alamatInput.value.trim() })
        })
        .then(res => res.json())
        .then(data => showToast(data.message || "Alamat berhasil diperbarui!", "success"))
        .catch(() => showToast("Gagal menyimpan alamat!", "error"));
    });

    // Avatar
    const avatarInput = document.getElementById("avatarInput");
    const avatarPreview = document.getElementById("avatarPreview");

    avatarPreview.addEventListener("click", ()=>avatarInput.click());
    avatarInput.addEventListener("change", function(){
    if(!this.files[0]) return;

    avatarPreview.src = URL.createObjectURL(this.files[0]);

    const formData = new FormData();
    formData.append("avatar", this.files[0]);

    fetch("{{ route(auth()->user()->role . '.profile.avatar') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => showToast(data.message || "Avatar berhasil diperbarui!", "success"))
    .catch(() => showToast("Gagal mengubah avatar!", "error"));
});
    // Logout
    const logoutBtn = document.getElementById("logoutBtn");
    logoutBtn?.addEventListener("click", ()=>openModal("logoutModal"));
    function openModal(id){document.getElementById(id).style.display="flex";}
    function closeModal(id){document.getElementById(id).style.display="none";}
});
</script>
@endpush