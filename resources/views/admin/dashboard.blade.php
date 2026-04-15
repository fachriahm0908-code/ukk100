@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h4>
            <p>Selamat datang, {{ auth()->user()->name }}! Kelola semua pengaduan sarana sekolah.</p>
        </div>
        <div style="font-size:0.8rem; background:rgba(255,255,255,0.15); padding:8px 14px; border-radius:9px;">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->isoFormat('dddd, D MMMM Y') }}
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-stat card-stat-1 position-relative">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label mt-1">Total Pengaduan</div>
            <i class="bi bi-collection stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat card-stat-2 position-relative">
            <div class="stat-number">{{ $stats['menunggu'] }}</div>
            <div class="stat-label mt-1">Menunggu Review</div>
            <i class="bi bi-hourglass-split stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat position-relative" style="background:linear-gradient(135deg,#4fa3e0,#2979d0);">
            <div class="stat-number">{{ $stats['diproses'] }}</div>
            <div class="stat-label mt-1">Sedang Diproses</div>
            <i class="bi bi-gear-wide-connected stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-stat card-stat-3 position-relative">
            <div class="stat-number">{{ $stats['selesai'] }}</div>
            <div class="stat-label mt-1">Selesai</div>
            <i class="bi bi-patch-check stat-icon"></i>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row g-4">
        <!-- Pengaduan Terbaru -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-modern mb-0 w-100">
                    <thead>
                        <tr>
                            <th>Pengaduan</th>
                            <th>Siswa</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduanTerbaru as $p)
                        <tr>
                            <td>
                                <div class="fw-600" style="font-size:0.875rem;">{{ Str::limit($p->judul, 35) }}</div>
                                <span class="badge" style="background:#deeeff; color:#1a4a8a; font-size:0.7rem; border-radius:5px;">{{ $p->kategori }}</span>
                            </td>
                            <td>
                                <div style="font-size:0.8rem; font-weight:600;">{{ $p->user->name }}</div>
                                <div style="font-size:0.72rem; color:#3a5168;">{{ $p->lokasi ?? '-' }}</div>
                            </td>
                            <td><span class="badge-status badge-{{ $p->prioritas }}">{{ ucfirst($p->prioritas) }}</span></td>
                            <td><span class="badge-status badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                            <td style="font-size:0.8rem; color:#3a5168;">{{ $p->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-1"></i>Belum ada pengaduan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Side Panel -->
    <div class="col-lg-4">
    </div>
</div>
</div>
@endsection
