@extends('layouts.siswa')

@section('content')
<div class="container p-4">
    <h3>Tambah Laporan</h3>

    <form action="{{ route('siswa.laporan.store') }}" method="POST">
        @csrf

        <input type="text" name="title" placeholder="Judul" class="form-control mb-2">
        <input type="text" name="category" placeholder="Kategori" class="form-control mb-2">
        <textarea name="content" placeholder="Isi laporan" class="form-control mb-2"></textarea>

        <button class="btn btn-dark">Kirim</button>
    </form>
</div>
@endsection
