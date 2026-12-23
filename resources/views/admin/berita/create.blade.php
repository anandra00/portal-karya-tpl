@extends('admin.layouts.app')

@section('title', 'Tambah Berita')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Tambah Berita</h1>
        <p class="page-subtitle">Formulir penambahan berita dan informasi terbaru</p>
    </div>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" style="width: 16px; height: 16px;" /> Kembali
    </a>
</div>

<div class="form-card" style="max-width: 800px;">
    @if ($errors->any())
        <div style="background-color: #FEF2F2; color: #991B1B; padding: 1rem; border-radius: 2px; margin-bottom: 1.5rem; border: 1px solid #FECACA;">
            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; margin-bottom: 0.5rem;">
                <x-icon name="alert" style="width: 16px; height: 16px;" /> Periksa kembali isian formulir:
            </div>
            <ul style="margin: 0; padding-left: 1.25rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div style="background-color: #ECFDF5; color: #065F46; padding: 1rem; border-radius: 2px; margin-bottom: 1.5rem; border: 1px solid #A7F3D0; display: flex; align-items: center; gap: 8px;">
            <x-icon name="check" style="width: 16px; height: 16px;" /> {{ session('success') }}
        </div>
    @elseif(session('error'))
        <div style="background-color: #FEF2F2; color: #991B1B; padding: 1rem; border-radius: 2px; margin-bottom: 1.5rem; border: 1px solid #FECACA; display: flex; align-items: center; gap: 8px;">
            <x-icon name="alert" style="width: 16px; height: 16px;" /> {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label for="judul" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Judul Berita <span style="color: var(--danger);">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Masukkan judul berita" class="form-control">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="tanggal_publikasi" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Tanggal Publikasi <span style="color: var(--danger);">*</span></label>
            <input type="date" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', date('Y-m-d')) }}" required class="form-control">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="gambar" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Gambar Berita</label>
            <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-control">
            <small style="color: var(--text-muted); display: block; margin-top: 0.25rem;">Format: JPG, PNG. Maksimal 2 MB. Rekomendasi rasio 16:9.</small>
        </div>

        <div style="margin-bottom: 2rem;">
            <label for="isi" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Isi Berita <span style="color: var(--danger);">*</span></label>
            <textarea id="isi" name="isi" required rows="10" placeholder="Masukkan konten berita selengkapnya..." class="form-control" style="resize: vertical;">{{ old('isi') }}</textarea>
        </div>

        <div class="action-group">
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" style="width: 16px; height: 16px;" /> Simpan Berita
            </button>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
