@extends('admin.layouts.app')

@section('title', 'Validasi Karya')

@section('content')
@php
    $safeUrl = \App\Support\ImageUploader::safeHttpUrl($karya->link_pengumpulan);
    $hasPreview = $karya->preview_karya && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->preview_karya);
    $hasPdf = $karya->file_karya && \Illuminate\Support\Facades\Storage::disk('public')->exists($karya->file_karya);
@endphp

<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Validasi Karya</h1>
        <p class="page-subtitle">Periksa detail karya lalu setujui atau tolak pengajuan.</p>
    </div>
    <a href="{{ route('karya.validasi') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" style="width:16px;height:16px;" />
        <span>Kembali ke Antrean</span>
    </a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:1.25rem;align-items:start;">
    <div class="form-card" style="max-width:100%;">
        <div style="display:grid;gap:1rem;font-size:0.95rem;">
            <div>
                <div style="font-size:0.75rem;font-family:'IBM Plex Mono',monospace;color:var(--text-muted);">JUDUL</div>
                <strong style="font-size:1.15rem;">{{ $karya->judul }}</strong>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <div style="font-size:0.75rem;font-family:'IBM Plex Mono',monospace;color:var(--text-muted);">TIM PEMBUAT</div>
                    <span>{{ $karya->tim_pembuat }}</span>
                </div>
                <div>
                    <div style="font-size:0.75rem;font-family:'IBM Plex Mono',monospace;color:var(--text-muted);">KATEGORI / TAHUN</div>
                    <span>{{ $karya->kategori }} · {{ $karya->tahun }}</span>
                </div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-family:'IBM Plex Mono',monospace;color:var(--text-muted);">DESKRIPSI</div>
                <p style="margin-top:4px;line-height:1.6;color:var(--text-main);">{!! nl2br(e($karya->deskripsi)) !!}</p>
            </div>
            <div>
                <div style="font-size:0.75rem;font-family:'IBM Plex Mono',monospace;color:var(--text-muted);margin-bottom:4px;">TAUTAN &amp; BERKAS</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @if($safeUrl)
                        <a href="{{ $safeUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                            <x-icon name="external" style="width:14px;height:14px;" />
                            <span>Buka Tautan Karya</span>
                        </a>
                    @else
                        <span style="font-size:0.85rem;color:var(--text-muted);">Tidak ada tautan eksternal valid.</span>
                    @endif
                    @if($hasPdf)
                        <a href="{{ asset('storage/' . $karya->file_karya) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                            <x-icon name="file-pdf" style="width:14px;height:14px;" />
                            <span>Buka Dokumen PDF</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <hr style="border:none;border-top:1px solid var(--border-color);margin:1.5rem 0;">

        {{-- Gunakan route approve/reject agar ActivityLog, email, dan notifikasi mahasiswa terkirim --}}
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:0.75rem;">Keputusan Validasi</h3>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <form action="{{ route('admin.karya.approve', $karya->id) }}" method="POST" style="margin:0;flex:1;min-width:160px;">
                @csrf
                <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:0.7rem 1rem;">
                    <x-icon name="check" style="width:16px;height:16px;" />
                    <span>Setujui &amp; Publikasikan</span>
                </button>
            </form>
            <form action="{{ route('admin.karya.reject', $karya->id) }}" method="POST" style="margin:0;flex:1;min-width:140px;">
                @csrf
                <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;padding:0.7rem 1rem;">
                    <x-icon name="close" style="width:16px;height:16px;" />
                    <span>Tolak Karya</span>
                </button>
            </form>
        </div>
    </div>

    <div class="form-card" style="max-width:100%;">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:0.75rem;">Pratinjau Gambar</h3>
        @if($hasPreview)
            <img src="{{ asset('storage/' . $karya->preview_karya) }}" alt="Pratinjau {{ $karya->judul }}" style="width:100%;height:auto;border:1px solid var(--border-color);">
            <a href="{{ asset('storage/' . $karya->preview_karya) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="width:100%;justify-content:center;margin-top:0.75rem;">
                <x-icon name="external" style="width:14px;height:14px;" />
                <span>Buka Gambar Penuh</span>
            </a>
        @else
            <div style="padding:3rem 1rem;border:1px dashed var(--border-color);text-align:center;color:var(--text-muted);font-size:0.9rem;">
                Tidak ada gambar pratinjau.
            </div>
        @endif
    </div>
</div>
@endsection
