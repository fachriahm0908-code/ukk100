@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4><i class="bi bi-house me-2"></i>Selamat Datang, {{ auth()->user()->name }}!</h4>
            <p>Pantau dan kelola pengaduan sarana sekolah Anda di sini</p>
        </div>
        <a href="{{ route('siswa.pengaduan.create') }}" class="btn text-white fw-600" 
           style="background:rgba(255,255,255,0.2); border:1px solid rgba(255,255,255,0.3); border-radius:10px; font-size:0.875rem;">
            <i class="bi bi-plus-circle me-2"></i>Buat Pengaduan Baru
        </a>
    </div>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-stat card-stat-1 position-relative">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label mt-1">Total Pengaduan</div>
            <i class="bi bi-folder2 stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat card-stat-2 position-relative">
            <div class="stat-number">{{ $stats['menunggu'] }}</div>
            <div class="stat-label mt-1">Menunggu</div>
            <i class="bi bi-clock stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat position-relative" style="background:linear-gradient(135deg,#4fa3e0,#2979d0);">
            <div class="stat-number">{{ $stats['diproses'] }}</div>
            <div class="stat-label mt-1">Diproses</div>
            <i class="bi bi-arrow-repeat stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat card-stat-3 position-relative">
            <div class="stat-number">{{ $stats['selesai'] }}</div>
            <div class="stat-label mt-1">Selesai</div>
            <i class="bi bi-check2-circle stat-icon"></i>
        </div>
    </div>
</div>

    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduanTerbaru as $i => $p)
                <tr>
                    <td class="text-muted" style="font-size:0.8rem;">{{ $i+1 }}</td>
                    <td>
                        <div class="fw-600" style="font-size:0.875rem;">{{ Str::limit($p->judul, 35) }}</div>
                        <div class="text-muted" style="font-size:0.75rem;">{{ Str::limit($p->deskripsi, 50) }}</div>
                    </td>
                    <td>
                        <span class="badge" style="background:#deeeff; color:#1a4a8a; font-size:0.75rem; font-weight:600; border-radius:6px;">
                            {{ $p->kategori }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-status badge-{{ $p->prioritas }}">
                            {{ ucfirst($p->prioritas) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-status badge-{{ $p->status }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:0.8rem;">
                        {{ $p->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div style="color:#b0c4de;">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <p class="mb-2 fw-500">Belum ada pengaduan</p>
                            <a href="{{ route('siswa.pengaduan.create') }}" class="btn btn-primary-custom btn-sm text-white">
                                <i class="bi bi-plus me-1"></i> Buat Pengaduan Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Tips -->
@endsection
