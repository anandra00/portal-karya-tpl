@extends('admin.layouts.app')

@section('title', 'Edit Dosen')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Edit Dosen</h1>
        <p class="page-subtitle">Perbarui informasi {{ $dosen->nama }}.</p>
    </div>
    <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-card" style="max-width:720px;">
    <form action="{{ route('dosen.update', $dosen->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label" for="nama">Nama Dosen *</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $dosen->nama) }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="prodi">Program Studi *</label>
            <input type="text" id="prodi" name="prodi" value="{{ old('prodi', $dosen->prodi) }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="research_interest">Bidang Riset</label>
            <input type="text" id="research_interest" name="research_interest" value="{{ old('research_interest', $dosen->research_interest) }}" class="form-control">
        </div>

        <div class="form-group">
            <label class="form-label" for="foto">Ganti Foto (opsional, JPG/PNG/WebP maks 2 MB)</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>

        <div style="display:flex;gap:8px;margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
