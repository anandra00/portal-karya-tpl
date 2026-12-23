@extends('admin.layouts.app')

@section('title', 'Info Prodi')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Profil Program Studi</h1>
        <p class="page-subtitle">Kelola informasi mengenai TRPL Sekolah Vokasi IPB University</p>
    </div>
</div>

<div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));">
    {{-- Video Profil --}}
    <div class="dashboard-card" style="flex-direction: column; align-items: flex-start;">
        <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1rem;">
            <div style="width: 40px; height: 40px; border-radius: 2px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                <x-icon name="play" style="width: 18px; height: 18px;" />
            </div>
            <h3 style="font-size: 1.15rem; font-weight: 600; margin: 0; color: var(--text-main);">Video Profil</h3>
        </div>
        <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1.5rem; line-height: 1.55;">Perbarui video profil yang ditampilkan di halaman Profil Program Studi (/tentang).</p>
        <a href="{{ route('info-prodi.editType', ['kodeProdi' => $profil->kode_prodi ?? 'TRPL', 'type' => 'video']) }}" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: auto;">
            <x-icon name="edit" style="width: 15px; height: 15px;" /> Edit Video
        </a>
    </div>

    {{-- Visi & Misi --}}
    <div class="dashboard-card" style="flex-direction: column; align-items: flex-start;">
        <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1rem;">
            <div style="width: 40px; height: 40px; border-radius: 2px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                <x-icon name="book" style="width: 18px; height: 18px;" />
            </div>
            <h3 style="font-size: 1.15rem; font-weight: 600; margin: 0; color: var(--text-main);">Visi &amp; Misi</h3>
        </div>
        <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1.5rem; line-height: 1.55;">Sesuaikan teks visi dan misi resmi program studi TRPL.</p>
        <a href="{{ route('info-prodi.editType', ['kodeProdi' => $profil->kode_prodi ?? 'TRPL', 'type' => 'visi-misi']) }}" class="btn btn-secondary" style="width: 100%; justify-content: center; margin-top: auto;">
            <x-icon name="edit" style="width: 15px; height: 15px;" /> Edit Visi Misi
        </a>
    </div>

    {{-- Capaian --}}
    <div class="dashboard-card" style="flex-direction: column; align-items: flex-start;">
        <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1rem;">
            <div style="width: 40px; height: 40px; border-radius: 2px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                <x-icon name="star" style="width: 18px; height: 18px;" />
            </div>
            <h3 style="font-size: 1.15rem; font-weight: 600; margin: 0; color: var(--text-main);">Capaian</h3>
        </div>
        <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1.5rem; line-height: 1.55;">Perbarui catatan capaian dan prestasi terverifikasi program studi.</p>
        <a href="{{ route('info-prodi.editType', ['kodeProdi' => $profil->kode_prodi ?? 'TRPL', 'type' => 'capaian']) }}" class="btn btn-secondary" style="width: 100%; justify-content: center; margin-top: auto;">
            <x-icon name="edit" style="width: 15px; height: 15px;" /> Edit Capaian
        </a>
    </div>
</div>
@endsection
