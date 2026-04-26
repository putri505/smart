@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-clipboard-data"></i></div>
            <div>
                <div class="stat-num">{{ $totalLaporan }}</div>
                <div class="stat-label">Total Laporan</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-num">{{ $dalamProses }}</div>
                <div class="stat-label">Dalam Proses</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-num">{{ $selesai }}</div>
                <div class="stat-label">Selesai</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-x-circle"></i></div>
            <div>
                <div class="stat-num">{{ $ditolak }}</div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-people"></i></div>
            <div>
                <div class="stat-num">{{ $totalSiswa }}</div>
                <div class="stat-label">Total Siswa</div>
            </div>
        </div>
    </div>
</div>

<div class="card-box">
    <div class="card-box-header">
        <div class="card-box-title">Laporan Terbaru</div>
        <a href="{{ route('admin.kelola-laporan') }}" class="btn-outline-navy">Lihat Semua</a>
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
                </tr>
            </thead>
            <tbody>
                @forelse($laporanTerbaru as $laporan)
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
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
