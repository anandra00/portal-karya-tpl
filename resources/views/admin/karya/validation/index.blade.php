@extends('admin.layouts.app')

@section('title', 'Validasi Konten')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Validasi Konten</h1>
        <p class="page-subtitle">Daftar karya mahasiswa yang menunggu validasi</p>
    </div>
</div>

<div class="form-card" style="max-width: 100%;">
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        @forelse ($karyas as $karya)
            <div class="flex-responsive" style="padding: 1.25rem 1.5rem; border: 1px solid var(--border-color); border-radius: 2px; background: var(--bg-main);">
                <div style="display: flex; align-items: center; gap: 1rem;" class="word-break-all">
                    <div style="width: 40px; height: 40px; border-radius: 2px; border: 1px solid var(--border-color); background: #FFFFFF; color: var(--primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <x-icon name="file-pdf" style="width: 18px; height: 18px;" />
                    </div>
                    <div>
                        <h4 style="font-size: 1.05rem; font-weight: 600; margin: 0 0 0.25rem 0; color: var(--text-main);">{{ $karya->judul }}</h4>
                        <span style="font-size: 0.88rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 6px;">
                            <x-icon name="users" style="width: 14px; height: 14px;" /> {{ $karya->tim_pembuat }}
                        </span>
                    </div>
                </div>
                <div class="action-group">
                    <a href="{{ route('karya.form', $karya->id) }}" class="btn btn-primary" style="padding: 0.5rem 1.25rem;">
                        <x-icon name="check" style="width: 15px; height: 15px;" /> Validasi
                    </a>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 3.5rem 1.5rem; color: var(--text-muted);">
                <x-icon name="folder" style="width: 36px; height: 36px; margin: 0 auto 1rem;" />
                <h3 style="font-size: 1.15rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem;">Tidak ada antrean</h3>
                <p style="margin: 0;">Semua karya telah selesai divalidasi.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection