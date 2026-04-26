@extends('layouts.siswa')
@section('content')
<div class="container p-4">
    <div class="mb-4">
        <h3><b>Kelola Akun</b></h3>
        <p>Ubah informasi akun kamu</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Ubah Email -->
    <div class="card p-4 mb-4">
        <h5>Ubah Email</h5>
        <p class="text-muted">Email saat ini: <b>{{ $user->email }}</b></p>
        <form action="{{ route('siswa.akun.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Baru</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark">Simpan Email</button>
        </form>
    </div>

    <!-- Ubah Password -->
    <div class="card p-4">
        <h5>Ubah Password</h5>
        <form action="{{ route('siswa.akun.password') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Password Lama</label>
                <input type="password" name="password_lama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark">Simpan Password</button>
        </form>
    </div>
</div>
@endsection
