<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalLaporan   = Laporan::count();
        $dalamProses    = Laporan::where('status', 'proses')->count();
        $selesai        = Laporan::where('status', 'selesai')->count();
        $ditolak        = Laporan::where('status', 'ditolak')->count();
        $totalSiswa     = User::where('role', 'siswa')->count();
        $laporanTerbaru = Laporan::with('user')
                            ->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalLaporan', 'dalamProses', 'selesai', 'ditolak', 'totalSiswa', 'laporanTerbaru'
        ));
    }

    public function laporanSiswa(Request $request)
    {
        $status = $request->get('status', 'semua');
        $search = $request->get('search', '');

        $query = Laporan::with('user')->orderBy('created_at', 'desc');

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('username', 'like', "%{$search}%"));
            });
        }

        $laporanList = $query->paginate(15);

        return view('admin.laporan-siswa', compact('laporanList', 'status', 'search'));
    }

    public function kelolaLaporan(Request $request)
    {
        $status   = $request->get('status', 'semua');
        $search   = $request->get('search', '');
        $kategori = $request->get('kategori', 'semua');

        $query = Laporan::with('user')->where('is_archived', false)->orderBy('created_at', 'desc');

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }
        if ($kategori && $kategori !== 'semua') {
            $query->where('category', $kategori);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('username', 'like', "%{$search}%"));
            });
        }

        $laporanList  = $query->paginate(15);
        $kategoriList = Laporan::kategoriList();

        return view('admin.kelola-laporan', compact('laporanList', 'status', 'search', 'kategori', 'kategoriList'));
    }

    public function detailLaporan(Laporan $laporan)
    {
        $laporan->load('user');
        return view('admin.detail-laporan', compact('laporan'));
    }

    public function tanggapiLaporan(Request $request, Laporan $laporan)
    {
        $request->validate([
            'tanggapan' => 'required|string|min:5',
            'status'    => 'required|in:proses,selesai,ditolak',
        ], [
            'tanggapan.required' => 'Tanggapan wajib diisi.',
            'tanggapan.min'      => 'Tanggapan minimal 5 karakter.',
            'status.required'    => 'Status wajib dipilih.',
        ]);

        $laporan->update([
            'tanggapan'     => $request->tanggapan,
            'status'        => $request->status,
            'ditanggapi_at' => now(),
        ]);

        $judulMap = [
            'proses'  => 'Laporan Diproses',
            'selesai' => 'Laporan Selesai',
            'ditolak' => 'Laporan Ditolak',
        ];
        $pesanMap = [
            'proses'  => "Laporan \"{$laporan->title}\" sedang ditangani oleh admin.",
            'selesai' => "Laporan \"{$laporan->title}\" telah selesai ditangani.",
            'ditolak' => "Laporan \"{$laporan->title}\" telah ditolak.",
        ];

        Notifikasi::create([
            'user_id'    => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'judul'      => $judulMap[$request->status],
            'pesan'      => $pesanMap[$request->status], // ← pakai kolom pesan
            'tipe'       => $request->status,
        ]);

        return redirect()->route('admin.kelola-laporan')
            ->with('success', 'Laporan berhasil ditanggapi.');
    }

    public function arsipLaporan(Laporan $laporan)
    {
        $laporan->update(['is_archived' => true]);
        return redirect()->route('admin.kelola-laporan')
            ->with('success', 'Laporan berhasil diarsipkan.');
    }

    public function hapusLaporan(Laporan $laporan)
    {
        $laporan->delete();
        return redirect()->route('admin.kelola-laporan')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function ubahStatus(Request $request, Laporan $laporan)
    {
        $request->validate(['status' => 'required|in:proses,selesai,ditolak']);
        $laporan->update(['status' => $request->status]);
        return redirect()->route('admin.kelola-laporan')
            ->with('success', 'Status berhasil diubah.');
    }

    public function notifikasi()
    {
        $notifikasiList = Laporan::with('user')
                            ->where('status', 'proses')
                            ->where('is_archived', false)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('admin.notifikasi', compact('notifikasiList'));
    }
}
