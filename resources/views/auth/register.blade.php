@extends('layouts.app')

@section('title', 'Daftar - Pengaduan Sarana Sekolah')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card" style="max-width:460px;">
        <div class="auth-logo">📝</div>
        <h5 class="text-center fw-800 mb-1" style="font-weight:800; color:#0a2342;">Daftar Akun Baru</h5>
        <p class="text-center text-muted mb-4" style="font-size:0.85rem;">Buat akun untuk mengakses sistem pengaduan</p>

        @if($errors->any())
        <div class="alert alert-danger alert-custom mb-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@sekolah.sch.id" value="{{ old('email') }}" required>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Kelas / NIS (opsional)</label>
                <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI IPA 1 / 2024001" value="{{ old('kelas') }}">
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 text-white">
                <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="text-muted" style="font-size:0.8rem;">Sudah punya akun?
                <a href="{{ route('login') }}" style="color:#2979d0; font-weight:600;">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
