<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total buku
        $totalBuku = DB::table('buku')->count();

        // Total petugas
        $totalPetugas = DB::table('users')
            ->where('role', 'petugas')
            ->count();

        // Sedang dipinjam
        $sedangDipinjam = DB::table('pinjaman')
            ->where('status', 'disetujui')
            ->count();

        // Menunggu approval
        $menungguApproval = DB::table('pinjaman')
            ->where('status', 'pending')
            ->count();

        // Data peminjaman menunggu approval
        $pendingList = DB::table('pinjaman')
            ->join('users', 'pinjaman.user_id', '=', 'users.id')
            ->join('buku', 'pinjaman.buku_id', '=', 'buku.id')
            ->select(
                'pinjaman.id',
                'users.nama_lengkap',
                'buku.judul',
                'pinjaman.tanggal_peminjaman',
                'pinjaman.status'
            )
            ->where('pinjaman.status', 'pending')
            ->orderByDesc('pinjaman.created_at')
            ->get();

        // ⚠️ THIS PART YOU MISSED
        return view('admin.dashboard', compact(
            'totalBuku',
            'totalPetugas',
            'sedangDipinjam',
            'menungguApproval',
            'pendingList'
        ));
    }

    public function approve($id)
    {
        DB::table('pinjaman')
            ->where('id', $id)
            ->update(['status' => 'disetujui']);

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    public function decline($id)
    {
        DB::table('pinjaman')
            ->where('id', $id)
            ->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman berhasil ditolak');
    }
}
