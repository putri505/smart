@extends('layouts.admin')
@section('title', 'Kelola Laporan')
@section('page-title', 'Kelola Laporan')

@section('content')
<div class="card-box">
    <div class="card-box-header">
        <div class="card-box-title">Kelola Laporan</div>
    </div>
    <div class="p-3 border-bottom">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control" style="max-width:220px"
                placeholder="Cari..." value="{{ $search }}">
            <select name="status" class="form-select" style="max-width:150px">
                <option value="semua" {{ $status=='semua'?'selected':'' }}>Semua Status</option>
                <option value="proses" {{ $status=='proses'?'selected':'' }}>Proses</option>
                <option value="selesai" {{ $status=='selesai'?'selected':'' }}>Selesai</option>
                <option value="ditolak" {{ $status=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
            <select name="kategori" class="form-select" style="max-width:160px">
                <option value="semua">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                <option value="{{ $kat }}" {{ $kategori==$kat?'selected':'' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <button class="btn-navy">Filter</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" style="font-size:14px;">
            <thead style="background:#f9f6f0;">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Siswa</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanList as $laporan)
                <tr>
                    <td class="px-4 py-3">{{ $laporan->title }}</td>
                    <td class="py-3">{{ $laporan->category }}</td>
                    <td class="py-3">{{ $laporan->user->username ?? '-' }}</td>
                    <td class="py-3">{{ $laporan->created_at->format('d M Y') }}</td>
                    <td class="py-3">
                        @if($laporan->status == 'proses')
                            <span class="badge-proses">Proses</span>
                        @elseif($laporan->status == 'selesai')
                            <span class="badge-selesai">Selesai</span>
                        @elseif($laporan->status == 'ditolak')
                            <span class="badge-ditolak">Ditolak</span>
                        @else
                            <span class="badge bg-secondary">{{ $laporan->status }}</span>
                        @endif
                    </td>
                    <td class="py-3 d-flex gap-1">
                        <a href="{{ route('admin.detail-laporan', $laporan->id) }}"
                           class="btn btn-sm btn-outline-secondary">Detail</a>
                        <form action="{{ route('admin.arsip-laporan', $laporan->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-warning">Arsip</button>
                        </form>
                        <form action="{{ route('admin.hapus-laporan', $laporan->id) }}" method="POST"
                            onsubmit="return confirm('Hapus laporan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $laporanList->links() }}</div>
</div>
@endsection
