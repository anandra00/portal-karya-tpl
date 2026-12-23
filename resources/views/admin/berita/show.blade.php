@extends('admin.layouts.app')

@section('title', 'Detail Berita')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Detail Berita</h1>
        <p class="page-subtitle">Pratinjau konten berita yang dipublikasikan</p>
    </div>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" style="width: 16px; height: 16px;" /> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="dashboard-card" style="display: block;">
            <h2 style="font-size: 1.45rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-main); line-height: 1.3;">
                {{ $berita->judul }}
            </h2>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem; color: var(--text-muted); font-size: 0.9rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--border-color);">
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <x-icon name="user" style="width: 15px; height: 15px;" /> Penulis: {{ $berita->user->name ?? ('ID ' . $berita->user_id) }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <x-icon name="calendar" style="width: 15px; height: 15px;" /> Dipublikasikan: {{ $berita->tanggal_publikasi ? \Carbon\Carbon::parse($berita->tanggal_publikasi)->translatedFormat('d F Y') : '-' }}
                </span>
            </div>

            <div style="font-size: 1rem; line-height: 1.8; color: var(--text-main); white-space: pre-wrap;">{{ $berita->isi }}</div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dashboard-card" style="display: block;">
            <h3 style="font-size: 1.05rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-main);">Gambar Berita</h3>
            @php
                $beritaImg = $berita->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($berita->gambar)
                    ? asset('storage/' . $berita->gambar)
                    : null;
            @endphp
            @if($beritaImg)
                <img src="{{ $beritaImg }}" alt="{{ $berita->judul }}" style="width: 100%; height: auto; border-radius: 2px; border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
            @else
                <div style="width: 100%; height: 200px; background: var(--bg-main); border-radius: 2px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
                    <div style="text-align: center;">
                        <x-icon name="image" style="width: 28px; height: 28px; margin: 0 auto 8px;" />
                        <p style="margin: 0; font-size: 0.85rem;">Tidak ada gambar tersedia</p>
                    </div>
                </div>
            @endif

            <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <x-icon name="edit" style="width: 16px; height: 16px;" /> Edit Berita Ini
            </a>
        </div>
    </div>
</div>
@endsection
