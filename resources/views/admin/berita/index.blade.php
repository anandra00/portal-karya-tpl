@extends('admin.layouts.app')

@section('title', 'Daftar Berita')

@push('styles')
<style>
    .tabs-container {
        display: flex;
        border-bottom: 2px solid var(--border-color);
        margin-bottom: 1.5rem;
        gap: 1.5rem;
    }
    .tab-button {
        background: none;
        border: none;
        padding: 0.75rem 0.5rem;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        position: relative;
        transition: var(--transition-fast);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 44px;
    }
    .tab-button:hover {
        color: var(--primary);
    }
    .tab-button.active {
        color: var(--primary);
    }
    .tab-button.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: var(--primary);
    }
    .tab-button:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
<div x-data="{ activeTab: 'active' }">
    <!-- Page Header -->
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 class="page-title">Daftar Berita</h1>
            <p class="page-subtitle">Kelola informasi dan berita terbaru program studi</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary" style="padding: 0.5rem 1rem; border-radius: 2px; display: inline-flex; align-items: center; gap: 6px;">
            <x-icon name="plus" style="width: 16px; height: 16px;" /> Tambah Berita
        </a>
    </div>

    <!-- Tabs Navigation -->
    <div class="tabs-container" role="tablist" aria-label="Status berita">
        <button type="button" role="tab" :aria-selected="activeTab === 'active'" class="tab-button" :class="activeTab === 'active' ? 'active' : ''" @click="activeTab = 'active'">
            <x-icon name="file-pdf" style="width: 15px; height: 15px;" />
            Berita Aktif ({{ count($berita) }})
        </button>
        <button type="button" role="tab" :aria-selected="activeTab === 'trash'" class="tab-button" :class="activeTab === 'trash' ? 'active' : ''" @click="activeTab = 'trash'">
            <x-icon name="trash" style="width: 15px; height: 15px;" />
            Sampah ({{ count($trashed) }})
        </button>
    </div>

    <!-- Tab 1: Berita Aktif -->
    <div x-show="activeTab === 'active'" role="tabpanel">
        <div class="card-grid" style="grid-template-columns: 1fr;">
            @forelse ($berita as $item)
                @php
                    $beritaImg = $item->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->gambar)
                        ? asset('storage/' . $item->gambar)
                        : null;
                @endphp
                <div class="dashboard-card" style="display: flex; flex-direction: row; align-items: flex-start; gap: 1.5rem; padding: 1.5rem;">
                    @if($beritaImg)
                        <img src="{{ $beritaImg }}" alt="{{ $item->judul }}"
                             style="width: 200px; height: 140px; object-fit: cover; border-radius: 2px; flex-shrink: 0; border: 1px solid var(--border-color);">
                    @else
                        <div class="news-img-fallback" style="width: 200px; height: 140px; background: var(--bg-main); border-radius: 2px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; color: var(--text-muted); border: 1px solid var(--border-color); flex-shrink: 0; font-size: 0.75rem;">
                            <x-icon name="image" style="width: 22px; height: 22px;" />
                            <span>Tanpa foto</span>
                        </div>
                    @endif

                    <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 100%; min-width: 0;">
                        <div>
                            <h3 style="font-size: 1.15rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; line-height: 1.35;">
                                {{ $item->judul }}
                            </h3>

                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.75rem;">
                                <span style="display: inline-flex; align-items: center; gap: 5px;">
                                    <x-icon name="user" style="width: 14px; height: 14px;" /> {{ $item->user->name ?? 'Admin' }}
                                </span>
                                <span style="display: inline-flex; align-items: center; gap: 5px;">
                                    <x-icon name="calendar" style="width: 14px; height: 14px;" /> {{ $item->tanggal_publikasi ? $item->tanggal_publikasi->translatedFormat('d F Y') : 'Belum dijadwalkan' }}
                                </span>
                            </div>

                            <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.55; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $item->excerpt }}
                            </p>
                        </div>

                        <div class="action-group" style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <a href="{{ route('admin.berita.show', $item->id) }}" class="btn btn-secondary" style="padding: 0.45rem 1rem; font-size: 0.85rem; border-radius: 2px;">
                                Lihat
                            </a>

                            <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn btn-secondary" style="padding: 0.45rem 1rem; font-size: 0.85rem; border-radius: 2px;">
                                Edit
                            </a>

                            <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" class="delete-form" data-name="{{ $item->judul }}" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.45rem 1rem; font-size: 0.85rem; border-radius: 2px;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="dashboard-card" style="justify-content: center; text-align: center; padding: 3.5rem 1.5rem;">
                    <div>
                        <x-icon name="file-pdf" style="width: 36px; height: 36px; color: var(--text-muted); margin: 0 auto 1rem;" />
                        <h3 style="font-size: 1.1rem; color: var(--text-main);">Belum ada berita terpublikasi</h3>
                        <p style="color: var(--text-muted); margin-top: 0.5rem; margin-bottom: 1.25rem;">Bagikan informasi terbaru tentang program studi kepada pengunjung.</p>
                        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary" style="border-radius: 2px;">
                            Tambah Berita Pertama
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Tab 2: Sampah / Terhapus -->
    <div x-show="activeTab === 'trash'" x-cloak role="tabpanel">
        <div class="card-grid" style="grid-template-columns: 1fr;">
            @forelse ($trashed as $item)
                @php
                    $trashedImg = $item->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->gambar)
                        ? asset('storage/' . $item->gambar)
                        : null;
                @endphp
                <div class="dashboard-card" style="display: flex; flex-direction: row; align-items: flex-start; gap: 1.5rem; padding: 1.5rem; border: 1px dashed var(--danger);">
                    @if($trashedImg)
                        <img src="{{ $trashedImg }}" alt="{{ $item->judul }}"
                             style="width: 200px; height: 140px; object-fit: cover; border-radius: 2px; flex-shrink: 0; border: 1px solid var(--border-color); opacity: 0.7;">
                    @else
                        <div class="news-img-fallback" style="width: 200px; height: 140px; background: var(--bg-main); border-radius: 2px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; color: var(--text-muted); border: 1px dashed var(--border-color); flex-shrink: 0; font-size: 0.75rem;">
                            <x-icon name="image" style="width: 22px; height: 22px;" />
                            <span>Tanpa foto</span>
                        </div>
                    @endif

                    <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 100%; min-width: 0;">
                        <div>
                            <h3 style="font-size: 1.15rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; line-height: 1.35; text-decoration: line-through;">
                                {{ $item->judul }}
                            </h3>

                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.75rem;">
                                <span style="display: inline-flex; align-items: center; gap: 5px;">
                                    <x-icon name="user" style="width: 14px; height: 14px;" /> {{ $item->user->name ?? 'Admin' }}
                                </span>
                                <span style="display: inline-flex; align-items: center; gap: 5px;">
                                    <x-icon name="calendar" style="width: 14px; height: 14px;" /> Dihapus pada: {{ $item->deleted_at ? $item->deleted_at->translatedFormat('d F Y, H:i') : '-' }}
                                </span>
                            </div>
                        </div>

                        <div class="action-group" style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <form action="{{ route('admin.berita.restore', $item->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn" style="padding: 0.45rem 1rem; font-size: 0.85rem; border-radius: 2px; background-color: var(--success); color: white; display: inline-flex; align-items: center; gap: 5px; border: 1px solid var(--success);">
                                    <x-icon name="rotate" style="width: 14px; height: 14px;" /> Pulihkan
                                </button>
                            </form>

                            <form action="{{ route('admin.berita.force-delete', $item->id) }}" method="POST" class="delete-form" data-name="Permanen: {{ $item->judul }}" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.45rem 1rem; font-size: 0.85rem; border-radius: 2px; display: inline-flex; align-items: center; gap: 5px;">
                                    <x-icon name="trash" style="width: 14px; height: 14px;" /> Hapus Permanen
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="dashboard-card" style="justify-content: center; text-align: center; padding: 3.5rem 1.5rem;">
                    <div>
                        <x-icon name="trash" style="width: 36px; height: 36px; color: var(--text-muted); margin: 0 auto 1rem;" />
                        <h3 style="font-size: 1.1rem; color: var(--text-main);">Keranjang sampah kosong</h3>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('styles')
<style>
    @media (max-width: 768px) {
        .dashboard-card {
            flex-direction: column !important;
        }
        .dashboard-card img, .news-img-fallback {
            width: 100% !important;
            height: 200px !important;
        }
    }
</style>
@endpush
@endsection