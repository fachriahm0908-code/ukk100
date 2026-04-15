@extends('layouts.app')

@section('title', 'Detail & Kelola Pengaduan')

@section('content')
<nav aria-label="breadcrumb" class="breadcrumb-custom mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:#2979d0;">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.pengaduan.index') }}" style="color:#2979d0;">Pengaduan</a></li>
        <li class="breadcrumb-item active">Detail #{{ str_pad($pengaduan->id, 4, '0', STR_PAD_LEFT) }}</li>
    </ol>
</nav>

@if(session('success'))
<div class="alert alert-success alert-custom mb-3">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

<div class="row g-4">
    <!-- Detail -->
    <div class="col-lg-7">
        <div class="card-modern p-4">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <span style="font-size:0.75rem; color:#3a5168; font-weight:600;">#{{ str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT) }}</span>
                    <h5 class="fw-700 mb-2 mt-1" style="font-weight:700; color:#0a2342;">{{ $pengaduan->judul }}</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge" style="background:#deeeff; color:#1a4a8a; border-radius:6px; font-size:0.75rem;">{{ $pengaduan->kategori }}</span>
                        <span class="badge-status badge-{{ $pengaduan->prioritas }}">{{ ucfirst($pengaduan->prioritas) }}</span>
                        <span class="badge-status badge-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span>
                    </div>
                </div>
            </div>

            <div class="row g-2 mb-4">
                <div class="col-6">
                    <div style="background:#f0f7ff; border-radius:8px; padding:10px;">
                        <div style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.5px; color:#3a5168; font-weight:600;">Pelapor</div>
                        <div style="font-size:0.85rem; font-weight:600; color:#0a2342;">{{ $pengaduan->user->name }}</div>
                        <div style="font-size:0.72rem; color:#3a5168;">{{ $pengaduan->user->email }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div style="background:#f0f7ff; border-radius:8px; padding:10px;">
                        <div style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.5px; color:#3a5168; font-weight:600;">Lokasi</div>
                        <div style="font-size:0.85rem; font-weight:600; color:#0a2342;">{{ $pengaduan->lokasi ?: 'Tidak disebutkan' }}</div>
                        <div style="font-size:0.72rem; color:#3a5168;">{{ $pengaduan->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-600 mb-2" style="font-weight:600; font-size:0.8rem; color:#3a5168; text-transform:uppercase; letter-spacing:0.5px;">Deskripsi</h6>
                <div style="background:#f9fbff; border-radius:10px; padding:16px; font-size:0.875rem; line-height:1.7; border-left:3px solid #2979d0;">
                    {!! nl2br(e($pengaduan->deskripsi)) !!}
                </div>
            </div>

            @if($pengaduan->foto)
            <div class="mb-4">
                <h6 class="fw-600 mb-2" style="font-weight:600; font-size:0.8rem; color:#3a5168; text-transform:uppercase; letter-spacing:0.5px;">Foto Bukti</h6>
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto" class="img-fluid rounded" style="max-height:250px; border-radius:10px !important;">
            </div>
            @endif

            @if($pengaduan->respon_admin)
            <div style="background:linear-gradient(135deg,#d1e7dd,#e8f5e9); border-radius:12px; padding:16px; border-left:4px solid #2dba6a;">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span style="background:#2dba6a; color:white; border-radius:7px; padding:3px 10px; font-size:0.72rem; font-weight:700;">RESPON ADMIN</span>
                    <span style="font-size:0.72rem; color:#3a5168;">{{ $pengaduan->updated_at->format('d M Y, H:i') }}</span>
                </div>
                <p style="font-size:0.875rem; color:#0d2914; margin:0; line-height:1.6;">{{ $pengaduan->respon_admin }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Update Status -->
    <div class="col-lg-5">
        <div class="card-modern p-4">
            <h6 class="fw-700 mb-4" style="font-weight:700; color:#0a2342; border-bottom:2px solid #deeeff; padding-bottom:12px;">
                <i class="bi bi-sliders me-2" style="color:#2979d0;"></i>Update Status Pengaduan
            </h6>

            <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <div class="row g-2">
                        @foreach([['menunggu','clock-history','Menunggu','#fff3cd','#856404'],['diproses','arrow-repeat','Diproses','#cfe2ff','#084298'],['selesai','check2-circle','Selesai','#d1e7dd','#0a3622'],['ditolak','x-circle','Ditolak','#f8d7da','#58151c']] as $s)
                        <div class="col-6">
                            <label style="cursor:pointer; width:100%;">
                                <input type="radio" name="status" value="{{ $s[0] }}" 
                                       {{ $pengaduan->status === $s[0] ? 'checked' : '' }} 
                                       class="d-none status-radio" id="status-{{ $s[0] }}">
                                <div class="text-center p-2 rounded status-card {{ $pengaduan->status === $s[0] ? 'selected' : '' }}"
                                     style="border:2px solid {{ $pengaduan->status === $s[0] ? '#2979d0' : '#e0e8f5' }}; background:{{ $pengaduan->status === $s[0] ? '#f0f7ff' : 'white' }}; transition:all 0.2s;"
                                     data-for="status-{{ $s[0] }}">
                                    <i class="bi bi-{{ $s[1] }}" style="color:{{ $s[4] }}; font-size:1.2rem;"></i>
                                    <div style="font-size:0.78rem; font-weight:600; color:#0a2342; margin-top:2px;">{{ $s[2] }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Respon / Catatan Admin</label>
                    <textarea name="respon_admin" class="form-control" rows="4"
                              placeholder="Berikan informasi tindakan yang diambil, estimasi waktu penyelesaian, atau alasan penolakan...">{{ old('respon_admin', $pengaduan->respon_admin) }}</textarea>
                    <div class="form-text" style="font-size:0.75rem;">Respon ini akan terlihat oleh siswa pelapor</div>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100 text-white">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Quick Nav -->
        <div class="card-modern p-4 mt-3">
            <h6 class="fw-700 mb-3" style="font-weight:700; color:#0a2342; font-size:0.875rem;">
                <i class="bi bi-arrow-left-right me-2" style="color:#2979d0;"></i>Navigasi Cepat
            </h6>
            <div class="d-flex gap-2">
                @if($prev)
                <a href="{{ route('admin.pengaduan.show', $prev->id) }}" class="btn btn-outline-custom btn-sm flex-fill text-center">
                    <i class="bi bi-chevron-left me-1"></i>Sebelumnya
                </a>
                @endif
                @if($next)
                <a href="{{ route('admin.pengaduan.show', $next->id) }}" class="btn btn-outline-custom btn-sm flex-fill text-center">
                    Berikutnya<i class="bi bi-chevron-right ms-1"></i>
                </a>
                @endif
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-secondary btn-sm flex-fill text-center">
                    Daftar
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.status-card').forEach(card => {
        card.addEventListener('click', () => {
            const radioId = card.getAttribute('data-for');
            const radio = document.getElementById(radioId);
            radio.checked = true;
            document.querySelectorAll('.status-card').forEach(c => {
                c.style.border = '2px solid #e0e8f5';
                c.style.background = 'white';
            });
            card.style.border = '2px solid #2979d0';
            card.style.background = '#f0f7ff';
        });
    });
</script>
@endpush
@endsection
