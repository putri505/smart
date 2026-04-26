<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Report;
use App\Models\Notifikasi;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $totalLaporan   = Report::where('user_id', $user->id)->count();
        $dalamProses    = Report::where('user_id', $user->id)->where('status', 'proses')->count();
        $selesai        = Report::where('user_id', $user->id)->where('status', 'selesai')->count();
        $ditolak        = Report::where('user_id', $user->id)->where('status', 'ditolak')->count();
        $laporanTerbaru = Report::where('user_id', $user->id)->latest()->take(5)->get();

        return view('siswa.dashboard', compact(
            'totalLaporan', 'dalamProses', 'selesai', 'ditolak', 'laporanTerbaru'
        ));
    }

    public function laporan()
    {
        $laporanList = Report::where('user_id', Auth::id())->latest()->paginate(10);
        return view('siswa.laporan', compact('laporanList'));
    }

    public function tambahLaporan()
    {
        return view('siswa.create');
    }

    public function storeLaporan(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|string',
            'content'  => 'required|string',
        ]);

        Report::create([
            'user_id'  => Auth::id(),
            'title'    => $request->title,
            'category' => $request->category,
            'content'  => $request->content,
            'status'   => 'proses',
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Laporan berhasil dikirim!');
    }

    public function deleteLaporan($id)
    {
        $laporan = Report::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $laporan->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    }

    public function notifikasi()
    {
        $notifikasiList = Notifikasi::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('siswa.notifikasi', compact('notifikasiList'));
    }

    public function akun()
    {
        $user = Auth::user();
        return view('siswa.akun', compact('user'));
    }

    public function ubahPassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password'      => 'required|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password.required'      => 'Password baru wajib diisi.',
            'password.min'           => 'Password minimal 6 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function ubahEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah digunakan.',
        ]);

        Auth::user()->update(['email' => $request->email]);

        return back()->with('success', 'Email berhasil diubah.');
    }
}
