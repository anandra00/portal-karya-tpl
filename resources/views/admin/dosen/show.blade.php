@extends('admin.layouts.app')

@section('title', 'Detail Dosen')

@section('content')
@php
    $fotoUrl = null;
    if ($dosen->foto && is_file(public_path('storage/' . $dosen->foto))) {
        $fotoUrl = asset('storage/' . $dosen->foto);
    } elseif ($dosen->foto && is_file(public_path('images/' . basename($dosen->foto)))) {
        $fotoUrl = asset('images/' . basename($dosen->foto));
    }
@endphp

<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Detail Dosen</h1>
        <p class="page-subtitle">Informasi profil pengajar yang tercatat di portal.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-primary">Edit Data</a>
        <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="form-card" style="max-width:720px;display:flex;gap:1.5rem;flex-wrap:wrap;align-items:flex-start;">
    @if($fotoUrl)
        <img src="{{ $fotoUrl }}" alt="Foto {{ $dosen->nama }}" style="width:140px;height:175px;object-fit:cover;object-position:top;border:1px solid var(--border-color);">
    @endif
    <div style="flex:1;min-width:220px;display:grid;gap:0.75rem;">
        <div>
            <div style="font-family:'IBM Plex Mono',monospace;font-size:0.72rem;color:var(--text-muted);">NAMA</div>
            <strong style="font-size:1.2rem;">{{ $dosen->nama }}</strong>
        </div>
        <div>
            <div style="font-family:'IBM Plex Mono',monospace;font-size:0.72rem;color:var(--text-muted);">PROGRAM STUDI</div>
            <span>{{ $dosen->prodi }}</span>
        </div>
        <div>
            <div style="font-family:'IBM Plex Mono',monospace;font-size:0.72rem;color:var(--text-muted);">BIDANG RISET</div>
            <span>{{ $dosen->research_interest ?: '[PERLU DIISI]' }}</span>
        </div>
    </div>
</div>
@endsection
