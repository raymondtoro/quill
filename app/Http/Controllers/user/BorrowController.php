<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Pinjaman;
use App\Models\User;
use App\Notifications\PengembalianNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowController extends Controller
{
    public function store(Request $request, Buku $buku)
{
    $request->validate([
        'tanggal_pinjam' => 'required|date',
        'durasi' => 'required|integer|min:1'
    ]);

    if ($buku->stok <= 0) {
        return $this->respond($request, false, 'Stok habis.');
    }

    $alreadyBorrowed = Pinjaman::where('user_id', auth()->id())
        ->where('buku_id', $buku->id)
        ->whereIn('status', ['pending', 'disetujui'])
        ->exists();

    if ($alreadyBorrowed) {
        return $this->respond($request, false, 'Kamu sudah meminjam buku ini.');
    }

    $tanggalPinjam = Carbon::parse($request->tanggal_pinjam);
    $tanggalKembali = $tanggalPinjam->copy()->addDays((int) $request->durasi);

    Pinjaman::create([
        'user_id' => auth()->id(),
        'buku_id' => $buku->id,
        'tanggal_peminjaman' => $tanggalPinjam,
        'tanggal_pengembalian' => $tanggalKembali,
        'status' => 'pending'
    ]);


    return $this->respond($request, true, 'Buku berhasil dipinjam.');
}

    public function qr($id)
{
    $pinjaman = Pinjaman::findOrFail($id);

    return response()->json([
        'qr' => \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)
                ->generate($pinjaman->kode_unik ?? 'KODE123')
    ]);
}
public function kembali(Pinjaman $peminjaman)
{
    if ($peminjaman->status === 'dikembalikan') {
        return back()->with('error', 'Buku sudah dikembalikan.');
    }

    if ($peminjaman->status !== 'disetujui') {
        return back()->with('error', 'Status tidak valid.');
    }

    $denda = 0; // ← define outside

    DB::transaction(function () use ($peminjaman, &$denda) {

        $today = now();
        $expected = \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian);

        if ($today->greaterThan($expected)) {
            $lateDays = $expected->diffInDays($today);
            $denda = $lateDays * 5000;
        }

        // increment stock
        $peminjaman->buku()->increment('stok');

        // update loan
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => $today,
            'denda' => $denda
        ]);

        // notify admins
        $admins = User::whereIn('role', ['admin', 'petugas'])->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new PengembalianNotification(
                    $peminjaman->user->nama_lengkap,
                    $peminjaman->buku->judul
                )
            );
        }
    });

    return back()->with(
        'success',
        'Buku berhasil dikembalikan' .
        ($denda > 0 ? '. Denda: Rp ' . number_format($denda) : '')
    );
}
private function respond(Request $request, bool $success, string $message)
{
    if ($request->expectsJson()) {
        return response()->json([
            'success' => $success,
            'message' => $message
        ]);
    }

    return back()->with(
        $success ? 'success' : 'error',
        $message
    );
}
}