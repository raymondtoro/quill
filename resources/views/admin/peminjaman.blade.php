@extends('layouts.admin')

@section('title', 'Peminjaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/peminjaman.css') }}">
@endpush

@section('content')
@php
$role = auth()->user()->role;
@endphp

<div class="page-wrapper">

    <div class="page-header">
        <div>
            <h2>Peminjaman</h2>
            <p>Kelola peminjam Anda dengan mudah</p>
        </div>
    </div>

    <div class="card-wrapper">

        <div class="card-header-custom">
            <span>Peminjam Terbaru</span>

            
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Durasi / Tgl</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjaman as $item)
                <tr>

                    <td>
                        <div class="user-info">
                            <img src="{{ $item->user->avatar
                            ? asset('storage/' . $item->user->avatar)
                            : asset('assets/default-avatar.png') }}">
                            <div>
                                <div class="name">{{ $item->user->name }}</div>
                                <div class="email">{{ $item->user->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="book-title">{{ $item->buku->judul }}</div>
                        <div class="book-author">{{ $item->buku->penulis }}</div>
                    </td>

                    <td>
                        @if($item->tanggal_kembali)
                            @php
                                $days = now()->startOfDay()->diffInDays(
                                    \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay(),
                                    false
                                );
                            @endphp

                            @if($days < 0)
                                <span class="overdue">
                                    Telat {{ abs($days) }} hari
                                </span>
                            @elseif($days == 0)
                                Hari ini
                            @else
                                {{ $days }} hari lagi
                            @endif
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        <span class="status-text">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>

                    <td class="action-cell">
    @if(strtolower($item->status) === 'pending')
        <!-- Tolak -->
        <form action="{{ route($role.'.peminjaman.update', $item->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="ditolak">
            <button class="btn-reject">Tolak</button>
        </form>

        <!-- Terima -->
        <form action="{{ route($role.'.peminjaman.update', $item->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="disetujui">
            <button class="btn-accept">Terima</button>
        </form>
    @else
        <!-- Optional: show the final status instead of buttons -->
        <span class="status-text">{{ ucfirst($item->status) }}</span>
    @endif
</td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data peminjaman.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $peminjaman->links() }}
    </div>

</div>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@endsection