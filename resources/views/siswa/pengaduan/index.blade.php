@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4><i class="bi bi-megaphone me-2"></i>Pengaduan Saya</h4>
            <p>Daftar semua pengaduan yang pernah Anda buat</p>
        </div>
        <a href="{{ route('siswa.pengaduan.create') }}" class="btn text-white fw-600"
           style="background:rgba(255,255,255,0.2); border:1px solid rgba(255,255,255,0.3); border-radius:10px; font-size:0.875rem;">
            <i class="bi bi-plus-circle me-2"></i>Buat Pengaduan
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-custom mb-4">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif


<!-- Table -->
<div class="card-modern p-0">
    <div class="table-responsive overflow-hidden">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $i => $p)
                <tr>
                    <td class="text-muted" style="font-size:0.8rem;">{{ $pengaduans->firstItem() + $i }}</td>
                    <td>
                        <div class="fw-600" style="font-size:0.875rem;">{{ Str::limit($p->judul, 40) }}</div>
                        @if($p->respon_admin)
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background:#deeeff; color:#1a4a8a; font-size:0.75rem; font-weight:600; border-radius:6px;">{{ $p->kategori }}</span>
                    </td>
                    <td style="font-size:0.8rem; color:#3a5168;">{{ $p->lokasi ?? '-' }}</td>
                    <td><span class="badge-status badge-{{ $p->prioritas }}">{{ ucfirst($p->prioritas) }}</span></td>
                    <td><span class="badge-status badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td class="text-muted" style="font-size:0.8rem;">{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($p->status === 'menunggu')
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div style="color:#b0c4de;">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <p class="mb-2">Belum ada pengaduan ditemukan</p>
                            <a href="{{ route('siswa.pengaduan.create') }}" class="btn btn-primary-custom btn-sm text-white">
                                <i class="bi bi-plus me-1"></i> Buat Pengaduan
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengaduans->hasPages())
    <div class="p-3">
        {{ $pengaduans->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
