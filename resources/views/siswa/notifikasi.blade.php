@extends('layouts.siswa')
@section('content')
<div class="container p-4">
    <div class="mb-4">
        <h3><b>Notifikasi</b></h3>
        <p>Pemberitahuan terkait laporan kamu</p>
    </div>

    <div class="card p-3">
        @forelse($notifikasiList as $notif)
        <div class="border p-3 mb-2 {{ $notif->is_read ? '' : 'bg-light' }}">
            <div class="d-flex justify-content-between">
                <b>{{ $notif->judul }}</b>
                <small class="text-muted">{{ $notif->created_at->format('d M H:i') }}</small>
            </div>
            <p class="mb-0 mt-1">{{ $notif->pesan }}</p>
        </div>
        @empty
        <p class="text-center text-muted">Belum ada notifikasi.</p>
        @endforelse

        <div class="mt-3">{{ $notifikasiList->links() }}</div>
    </div>
</div>
@endsection
