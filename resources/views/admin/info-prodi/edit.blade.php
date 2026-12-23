@extends('admin.layouts.app')

@section('title', 'Edit Info Prodi')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Edit Info Prodi</h1>
        <p class="page-subtitle">Perbarui informasi {{ str_replace('-', ' ', $type) }} program studi</p>
    </div>
    <a href="{{ route('info-prodi.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('info-prodi.update', $profil->kode_prodi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @switch($type)
            @case('video')
                <div style="margin-bottom: 2rem;">
                    <label for="video" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Upload Video Baru</label>
                    <input type="file" id="video" name="video" accept="video/mp4,video/webm" class="form-control">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Format yang didukung: MP4 atau WebM. Maksimal ukuran sesuai konfigurasi server.</small>
                </div>
            @break

            @case('visi-misi')
                <div style="margin-bottom: 1.5rem;">
                    <label for="visi" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Visi</label>
                    <textarea id="visi" name="visi" class="form-control" style="height: 150px; resize: vertical;" placeholder="Masukkan visi program studi...">{{ old('visi', $profil->visi) }}</textarea>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label for="misi" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Misi</label>
                    <textarea id="misi" name="misi" class="form-control" style="height: 250px; resize: vertical;" placeholder="Masukkan misi program studi...">{{ old('misi', $profil->misi) }}</textarea>
                </div>
            @break

            @case('capaian')
                <div style="margin-bottom: 2rem;">
                    <label for="capaian" style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Capaian</label>
                    <textarea id="capaian" name="capaian" class="form-control" style="height: 250px; resize: vertical;" placeholder="Masukkan capaian program studi...">{{ old('capaian', $profil->capaian) }}</textarea>
                </div>
            @break
        @endswitch

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
            <x-icon name="check" style="width: 16px; height: 16px;" /> Simpan Perubahan
        </button>
    </form>
</div>
@endsection