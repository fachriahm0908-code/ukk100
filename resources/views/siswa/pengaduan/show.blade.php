@extends('layouts.app')

@section('title', 'Detail Pengaduan - Admin')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:#2979d0;">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.pengaduan.index') }}" style="color:#2979d0;">Pengaduan</a></li>
        <li class="breadcrumb-item active">Detail #{{ str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT) }}</li>
    </ol>
</nav>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    {{-- Kiri: Detail Pengaduan --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-text me-2"></i>Detail Pengaduan</span>
                <div class="d-flex gap-2">
                    @if($prev)
                        <a href="{{ route('admin.pengaduan.show', $prev->id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-chevron-left"></i> Sebelumnya
                        </a>
                    @endif
                    @if($next)
                        <a href="{{ route('admin.pengaduan.show', $next->id) }}" class="btn btn-sm btn-outline-secondary">
                            Berikutnya <i class="bi bi-chevron-right"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <h5 class="fw-bold mb-2" style="color:#0a2342;">{{ $pengaduan->judul }}</h5>
                <div class="d-flex gap-2 flex-wrap mb-4">
                    <span class="badge" style="background:#deeeff; color:#1a4a8a;">{{ $pengaduan->kategori }}</span>
                    <span class="badge bg-{{ $pengaduan->prioritas === 'tinggi' ? 'danger' : ($pengaduan->prioritas === 'sedang' ? 'warning text-dark' : 'secondary') }}">
                        {{ ucfirst($pengaduan->prioritas) }}
                    </span>
                    <span class="badge bg-{{ $pengaduan->status === 'selesai' ? 'success' : ($pengaduan->status === 'diproses' ? 'warning text-dark' : ($pengaduan->status === 'ditolak' ? 'danger' : 'primary')) }}">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div style="background:#f0f7ff; border-radius:9px; padding:12px;">
                            <div style="font-size:0.72rem; color:#3a5168; font-weight:600; text-transform:uppercase;">Pelapor</div>
                            <div style="font-size:0.875rem; font-weight:600; color:#0a2342; margin-top:2px;">
                                {{ $pengaduan->user->name }}
                                @if($pengaduan->user->kelas)
                                    <span style="font-weight:400; color:#3a5168;"> — {{ $pengaduan->user->kelas }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#f0f7ff; border-radius:9px; padding:12px;">
                            <div style="font-size:0.72rem; color:#3a5168; font-weight:600; text-transform:uppercase;">Lokasi</div>
                            <div style="font-size:0.875rem; font-weight:600; color:#0a2342; margin-top:2px;">{{ $pengaduan->lokasi ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#f0f7ff; border-radius:9px; padding:12px;">
                            <div style="font-size:0.72rem; color:#3a5168; font-weight:600; text-transform:uppercase;">Tanggal</div>
                            <div style="font-size:0.875rem; font-weight:600; color:#0a2342; margin-top:2px;">{{ $pengaduan->created_at->format('d F Y, H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#f0f7ff; border-radius:9px; padding:12px;">
                            <div style="font-size:0.72rem; color:#3a5168; font-weight:600; text-transform:uppercase;">NIS</div>
                            <div style="font-size:0.875rem; font-weight:600; color:#0a2342; margin-top:2px;">{{ $pengaduan->user->nis ?: '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 style="font-size:0.8rem; text-transform:uppercase; color:#3a5168; font-weight:600; letter-spacing:0.5px;">
                        <i class="bi bi-file-text me-1"></i>Deskripsi
                    </h6>
                    <div style="background:#f9fbff; border-radius:10px; padding:16px; font-size:0.875rem; line-height:1.7; color:#0d1b2a; border-left:3px solid #2979d0;">
                        {!! nl2br(e($pengaduan->deskripsi)) !!}
                    </div>
                </div>

                @if($pengaduan->foto)
                <div>
                    <h6 style="font-size:0.8rem; text-transform:uppercase; color:#3a5168; font-weight:600; letter-spacing:0.5px;">
                        <i class="bi bi-image me-1"></i>Foto Pendukung
                    </h6>
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto" 
                         class="img-fluid rounded" style="max-height:300px;">
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Kanan: Form Update Status --}}
    <div class="col-lg-4">
        <div class="card border-primary">
            <div class="card-header" style="background:#1557b0; color:#fff;">
                <i class="bi bi-pencil-square me-2"></i>Update Status Pengaduan
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:0.85rem;">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="menunggu"  {{ $pengaduan->status === 'menunggu'  ? 'selected' : '' }}>⏳ Menunggu</option>
                            <option value="diproses"  {{ $pengaduan->status === 'diproses'  ? 'selected' : '' }}>🔄 Diproses</option>
                            <option value="selesai"   {{ $pengaduan->status === 'selesai'   ? 'selected' : '' }}>✅ Selesai</option>
                            <option value="ditolak"   {{ $pengaduan->status === 'ditolak'   ? 'selected' : '' }}>❌ Ditolak</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:0.85rem;">Respon / Catatan Admin</label>
                        <textarea name="respon_admin" class="form-control" rows="5" 
                                  placeholder="Tulis respon atau catatan untuk siswa...">{{ old('respon_admin', $pengaduan->respon_admin) }}</textarea>
                        <div class="form-text">Respon ini akan ditampilkan ke siswa pelapor.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" style="background:#1557b0; border:none;">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- Info Singkat --}}
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Info Pengaduan</div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-2" style="font-size:0.82rem;">
                    <div class="d-flex justify-content-between">
                        <span style="color:#3a5168;">ID</span>
                        <span class="fw-semibold">#{{ str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:#3a5168;">Kategori</span>
                        <span class="fw-semibold">{{ $pengaduan->kategori }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:#3a5168;">Prioritas</span>
                        <span class="fw-semibold">{{ ucfirst($pengaduan->prioritas) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:#3a5168;">Terakhir Update</span>
                        <span class="fw-semibold">{{ $pengaduan->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection