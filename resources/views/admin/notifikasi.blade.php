@extends('layouts.admin')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')
<div class="card-box">
    <div class="card-box-header">
        <div class="card-box-title">Laporan Masuk (Perlu Ditangani)</div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" style="font-size:14px;">
            <thead style="background:#f9f6f0;">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Siswa</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifikasiList as $laporan)
                <tr>
                    <td class="px-4 py-3">{{ $laporan->title }}</td>
                    <td class="py-3">{{ $laporan->category }}</td>
                    <td class="py-3">{{ $laporan->user->username ?? '-' }}</td>
                    <td class="py-3">{{ $laporan->created_at->format('d M Y') }}</td>
                    <td class="py-3">
                        <a href="{{ route('admin.detail-laporan', $laporan->id) }}"
                           class="btn btn-sm btn-navy">Tangani</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Tidak ada notifikasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
