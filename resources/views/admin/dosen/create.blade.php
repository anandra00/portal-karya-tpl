@extends('admin.layouts.app')

@section('title', 'Tambah Dosen')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Dosen</h1>
    <p class="page-subtitle">Masukkan data dosen baru untuk program studi</p>
</div>

<div class="form-card">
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

    <form action="{{ route('dosen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label" for="foto">Unggah Foto</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
            <small style="color: var(--text-muted); display: block; margin-top: 0.25rem;">Format gambar (.jpg, .jpeg, .png, .webp). Maksimal 2 MB.</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="nama">Nama Dosen</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Masukkan nama lengkap beserta gelar" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="research_interest">Bidang Keahlian</label>
            <input type="text" id="research_interest" name="research_interest" value="{{ old('research_interest') }}" class="form-control" placeholder="Contoh: Rekayasa Web, Basis Data, Jaringan">
        </div>

        <div class="form-group">
            <label class="form-label" for="prodi">Program Studi</label>
            <input type="text" id="prodi" name="prodi" class="form-control" placeholder="Contoh: Teknologi Rekayasa Perangkat Lunak" value="{{ old('prodi', 'Teknologi Rekayasa Perangkat Lunak') }}">
        </div>

        <div class="form-group">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-control" required>
                <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="non-aktif" {{ old('status') === 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" style="width: 16px; height: 16px;" /> Simpan Data Dosen
            </button>
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
