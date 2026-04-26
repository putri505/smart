@extends('layouts.admin')
@section('title', 'Detail Laporan')
@section('page-title', 'Detail Laporan')

@section('content')
<div class="row g-4">
    <div class="col-md-7">
        <div class="card-box p-4">
            <h5 style="color:var(--navy);font-weight:700;">{{ $laporan->title }}</h5>
            <div class="d-flex gap-2 my-3">
                <span class="badge bg-secondary">{{ $laporan->category }}</span>
                @if($laporan->status == 'proses')
                    <span class="badge-proses">Proses</span>
                @elseif($laporan->status == 'selesai')
                    <span class="badge-selesai">Selesai</span>
                @elseif($laporan->status == 'ditolak')
                    <span class="badge-ditolak">Ditolak</span>
                @endif
            </div>
            <p style="color:#4b5563;font-size:14px;">{{ $laporan->content }}</p>
            <hr>
            <div style="font-size:13px;color:#6b7280;">
                <div><b>Siswa:</b> {{ $laporan->user->username ?? '-' }}</div>
                <div><b>Email:</b> {{ $laporan->user->email ?? '-' }}</div>
                <div><b>Tanggal:</b> {{ $laporan->created_at->format('d M Y H:i') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card-box p-4">
            <div class="card-box-title mb-3">Tanggapi Laporan</div>
            <form action="{{ route('admin.tanggapi-laporan', $laporan->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-size:13px;font-weight:600;">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="proses" {{ $laporan->status=='proses'?'selected':'' }}>Proses</option>
                        <option value="selesai" {{ $laporan->status=='selesai'?'selected':'' }}>Selesai</option>
                        <option value="ditolak" {{ $laporan->status=='ditolak'?'selected':'' }}>Ditolak</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size:13px;font-weight:600;">Tanggapan</label>
                    <textarea name="tanggapan" class="form-control" rows="5"
                        placeholder="Tulis tanggapan..." required>{{ $laporan->tanggapan }}</textarea>
                </div>
                <button type="submit" class="btn-navy w-100">Kirim Tanggapan</button>
            </form>
        </div>
        <div class="mt-3">
            <a href="{{ route('admin.kelola-laporan') }}" class="btn-outline-navy w-100 d-block text-center">
                ← Kembali
            </a>
        </div>
    </div>
</div>
@endsection
