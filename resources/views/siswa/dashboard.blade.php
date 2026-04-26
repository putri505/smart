@extends('layouts.siswa')

@section('content')
<div class="container p-4">

    <!-- Header -->
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h3><b>Dashboard</b></h3>
            <p>Selamat Datang {{ auth()->user()->name }}</p>
        </div>

        <!-- ✅ FIX DI SINI -->
        <a href="{{ route('siswa.laporan.tambah') }}" class="btn btn-dark">
            + Tambah Laporan
        </a>
    </div>

    <!-- Statistik -->
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <h2>{{ $totalLaporan }}</h2>
                <p>Total Laporan</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h2>{{ $dalamProses }}</h2>
                <p>Dalam Proses</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h2>{{ $selesai }}</h2>
                <p>Selesai</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <h2>{{ $ditolak }}</h2>
                <p>Ditolak</p>
            </div>
        </div>
    </div>

    <!-- Laporan -->
    <div class="card p-3">
        <h5>Laporan Terbaru</h5>

        @foreach($laporanTerbaru as $laporan)
        <div class="d-flex justify-content-between border p-2 mb-2">
            <div>
                <b>{{ $laporan->title }}</b><br>
                <small>{{ $laporan->category }}</small>
            </div>

            <div>
                {{ $laporan->created_at->format('d M H:i') }}
            </div>

            <div>
                <span class="badge
                    @if($laporan->status=='selesai') bg-success
                    @elseif($laporan->status=='proses') bg-warning
                    @elseif($laporan->status=='ditolak') bg-danger
                    @else bg-secondary
                    @endif">
                    {{ $laporan->status }}
                </span>
            </div>
        </div>
        @endforeach

    </div>

</div>
@endsection
