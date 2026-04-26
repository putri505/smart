@extends('layouts.siswa')
@section('content')
<div class="container p-4">
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h3><b>Laporan Saya</b></h3>
            <p>Daftar semua laporan yang telah kamu kirim</p>
        </div>
        <a href="{{ route('siswa.laporan.tambah') }}" class="btn btn-dark">
            + Tambah Laporan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-3">
        @forelse($laporanList as $laporan)
        <div class="d-flex justify-content-between border p-2 mb-2 align-items-center">
            <div>
                <b>{{ $laporan->title }}</b><br>
                <small>{{ $laporan->category }}</small>
            </div>
            <div>{{ $laporan->created_at->format('d M H:i') }}</div>
            <div>
                <span class="badge
                    @if($laporan->status=='selesai') bg-success
                    @elseif($laporan->status=='proses') bg-warning
                    @elseif($laporan->status=='ditolak') bg-danger
                    @else bg-secondary @endif">
                    {{ $laporan->status }}
                </span>
            </div>
            <div>
                <form action="{{ route('siswa.laporan.delete', $laporan->id) }}" method="POST"
                    onsubmit="return confirm('Hapus laporan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-center text-muted">Belum ada laporan.</p>
        @endforelse

        <div class="mt-3">{{ $laporanList->links() }}</div>
    </div>
</div>
@endsection
