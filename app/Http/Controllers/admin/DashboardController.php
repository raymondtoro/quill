<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Pinjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class DashboardController extends Controller
{
    public function index()
{
    $totalBuku = Buku::count();

    $totalPetugas = User::where('role','petugas')->count();

    $sedangDipinjam = Pinjaman::where('status','disetujui')->count();

    $menungguApproval = Pinjaman::where('status','pending')->count();

    // ✅ SAME MODEL AS USER RIWAYAT
    $riwayat = Pinjaman::with(['user','buku'])
    ->whereIn('status', ['disetujui','dikembalikan'])
    ->latest()
    ->paginate(10);
    
    return view('admin.dashboard', compact(
        'totalBuku',
        'totalPetugas',
        'sedangDipinjam',
        'menungguApproval',
        'riwayat'
    ));
}
    /**
     * ===============================
     * IMPORT PDF RIWAYAT
     * ===============================
     */
    public function downloadAllRiwayat()
{
    $riwayatPath = storage_path('app/public/riwayat');

    if (!is_dir($riwayatPath)) {
        return response()->json(['error' => 'No PDFs found'], 404);
    }

    $files = glob($riwayatPath . '/*.pdf');

    if (empty($files)) {
        return response()->json(['error' => 'No PDFs found'], 404);
    }

    // Create a temporary zip file
    $zipFileName = 'riwayat_pinjaman_' . time() . '.zip';
    $zipPath = storage_path('app/public/' . $zipFileName);

    $zip = new ZipArchive;
    if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
        foreach ($files as $file) {
            $zip->addFile($file, basename($file));
        }
        $zip->close();
    } else {
        return response()->json(['error' => 'Failed to create ZIP'], 500);
    }

    return response()->download($zipPath)->deleteFileAfterSend(true);
}
public function importPdf(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:pdf|max:5120'
    ]);

    $file = $request->file('file');

    // Save PDF in riwayat folder
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->storeAs('riwayat', $filename, 'public');

    return response()->json(['success' => 'PDF berhasil diimport']);
}
    /**
     * ===============================
     * GET DETAIL (MODAL)
     * ===============================
     */
    public function detail($id)
    {
        $data = DB::table('pinjaman')
            ->join('users', 'pinjaman.user_id', '=', 'users.id')
            ->join('buku', 'pinjaman.buku_id', '=', 'buku.id')
            ->select(
                'pinjaman.*',
                'users.nama_lengkap',
                'users.email',
                'users.avatar',
                'buku.judul',
                'buku.penulis'
            )
            ->where('pinjaman.id', $id)
            ->first();

        return response()->json($data);
    }


public function qr(Pinjaman $pinjaman)
{
    // later: generate QR
    $role = auth()->user()->role;
    return view("$role.pinjaman.qr", compact('pinjaman'));
}

public function pdf(Pinjaman $pinjaman)
{
    // later: export bukti PDF
    $role = auth()->user()->role;
    return view("$role.pinjaman.pdf", compact('pinjaman'));
}
}