@extends('admin.layouts.app')

@section('title', 'Edit Berita')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Edit Berita</h1>
        <p class="page-subtitle">Perbarui konten informasi atau berita</p>
    </div>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" style="width: 16px; height: 16px;" /> Kembali
    </a>
</div>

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

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card" style="max-width: 100%;">
            <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 1.5rem;">
                    <label for="judul" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Judul Berita <span style="color: var(--danger);">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required class="form-control">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="tanggal_publikasi" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Tanggal Publikasi <span style="color: var(--danger);">*</span></label>
                    <input type="date" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi ? \Carbon\Carbon::parse($berita->tanggal_publikasi)->format('Y-m-d') : '') }}" required class="form-control">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="gambar" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Upload Gambar Baru (Opsional)</label>
                    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-control">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.25rem;">Kosongkan jika tidak ingin mengubah gambar.</small>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label for="isi" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Isi Berita <span style="color: var(--danger);">*</span></label>
                    <textarea id="isi" name="isi" required rows="10" class="form-control" style="resize: vertical;">{{ old('isi', $berita->isi) }}</textarea>
                </div>

                <div class="action-group">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" style="width: 16px; height: 16px;" /> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="form-card" style="max-width: 100%;">
            <h3 style="font-size: 1.05rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-main);">Gambar Saat Ini</h3>
            @php
                $beritaImg = $berita->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($berita->gambar)
                    ? asset('storage/' . $berita->gambar)
                    : null;
            @endphp
            @if($beritaImg)
                <img src="{{ $beritaImg }}" alt="{{ $berita->judul }}" style="width: 100%; height: auto; border-radius: 2px; border: 1px solid var(--border-color);">
            @else
                <div style="width: 100%; height: 200px; background: var(--bg-main); border-radius: 2px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); border: 1px solid var(--border-color);">
                    <div style="text-align: center;">
                        <x-icon name="image" style="width: 28px; height: 28px; margin: 0 auto 8px;" />
                        <p style="margin: 0; font-size: 0.85rem;">Tidak ada gambar tersedia</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection