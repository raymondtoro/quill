<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Pinjaman;
use App\Models\User;
use App\Notifications\PengembalianNotification;
use App\Notifications\PinjamanStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * List semua peminjaman (Admin)
     */
    public function index()
    {
        $peminjaman = Pinjaman::with(['user', 'buku'])
    ->where('status', 'pending') // only pending loans
    ->latest()
    ->paginate(10);

        return view('admin.peminjaman', compact('peminjaman'));
    }

    /**
     * Detail peminjaman
     */
    public function show(Pinjaman $peminjaman)
    {
        $peminjaman->load(['user', 'buku']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    /**
     * Update status (Admin)
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,disetujui,ditolak,dikembalikan',
    ]);

    $peminjaman = Pinjaman::with(['user', 'buku'])->findOrFail($id);

    if ($peminjaman->status === $request->status) {
        return back()->with('info', 'Status tidak berubah.');
    }

    DB::transaction(function () use ($request, $peminjaman) {

        // ✅ if approving → decrease stock
        if ($request->status === 'disetujui') {
            if ($peminjaman->buku->stok <= 0) {
                throw new \Exception('Stok habis.');
            }

            $peminjaman->buku->decrement('stok');
        }

        // ✅ if rejecting after approved → return stock
        if ($peminjaman->status === 'disetujui' && $request->status === 'ditolak') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->update([
            'status' => $request->status
        ]);
    });

    // 🔔 notify user
    if (in_array($request->status, ['disetujui', 'ditolak'])) {
        $peminjaman->user->notify(
            new PinjamanStatusNotification(
                $request->status,
                $peminjaman->buku->judul,
                auth()->user()->nama_lengkap,
                auth()->user()->role,
                auth()->user()->avatar
            )
        );
    }

    return back()->with('success', 'Status peminjaman berhasil diperbarui.');
}
    /**
     * User meminjam buku
     */
    public function store(Request $request, Buku $buku)
    {
        if ($buku->stok <= 0) {
            return back()->withErrors('Stok buku habis.');
        }

        DB::transaction(function () use ($buku) {

            Pinjaman::create([
                'user_id' => auth()->id(),
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now(),
                'status' => 'pending', // always start as pending
            ]);

        });

        return back()->with('success', 'Buku berhasil dipinjam.');
    }

    /**
     * Proses pengembalian
     */
    public function kembali(Pinjaman $peminjaman)
{
    if ($peminjaman->status === 'dikembalikan') {
        return back()->with('error', 'Buku sudah dikembalikan.');
    }

    $peminjaman->load(['user','buku']);

    DB::transaction(function () use ($peminjaman) {

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        $peminjaman->buku->increment('stok');

        // notify admin + petugas
        $staff = User::whereIn('role', ['admin','petugas'])->get();

        foreach ($staff as $user) {
            $user->notify(
                new PengembalianNotification(
                    $peminjaman->user->nama_lengkap,
                    $peminjaman->buku->judul,
                    $peminjaman->user->avatar
                )
            );
        }
    });

    return back()->with('success', 'Buku berhasil dikembalikan.');
}
}