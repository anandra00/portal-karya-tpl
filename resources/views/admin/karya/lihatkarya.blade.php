@extends('admin.layouts.app')

@section('title', 'Kelola Karya')

@push('styles')
<style>
    .tabs-bar { display: flex; border-bottom: 1.5px solid var(--border-color); margin-bottom: 1.25rem; gap: 1rem; }
    .tab-btn { background: none; border: none; border-bottom: 3px solid transparent; padding: 0.7rem 0.25rem; font-size: 0.9rem; font-weight: 600; color: var(--text-muted); cursor: pointer; margin-bottom: -1.5px; }
    .tab-btn.active { color: var(--text-main); border-bottom-color: var(--accent); }
    .karya-admin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr)); gap: 1rem; }
    .karya-admin-card { background: var(--bg-card); border: 1px solid var(--border-color); padding: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem; }
    .status-pill { font-family: 'IBM Plex Mono', monospace; font-size: 0.72rem; font-weight: 500; padding: 2px 8px; border-radius: 2px; }
</style>
@endpush

@section('content')
@php
    $catList = $categories ?? \Modules\Karya\Models\Kategori::orderBy('name')->get();
@endphp

<div x-data="{
        activeTab: 'active',
        search: '',
        category: '',
        status: '',
        matches(el) {
            const q = this.search.toLowerCase().trim();
            const title = (el.dataset.judul || '').toLowerCase();
            const team = (el.dataset.tim || '').toLowerCase();
            const cat = el.dataset.kategori || '';
            const st = el.dataset.status || '';
            return (!q || title.includes(q) || team.includes(q)) &&
                   (!this.category || cat === this.category) &&
                   (!this.status || st === this.status);
        }
     }">

    <div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Kelola Karya</h1>
            <p class="page-subtitle">Daftar seluruh karya mahasiswa dan status validasinya.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('karya.create') }}" class="btn btn-primary">
                <x-icon name="plus" style="width:16px;height:16px;" />
                <span>Tambah Karya</span>
            </a>
            <a href="{{ route('karya.export') }}" class="btn btn-success">
                <x-icon name="download" style="width:16px;height:16px;" />
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <div class="tabs-bar" role="tablist">
        <button type="button" role="tab" class="tab-btn" :class="activeTab === 'active' ? 'active' : ''" :aria-selected="(activeTab === 'active').toString()" @click="activeTab = 'active'">
            Karya Aktif ({{ count($karyas) }})
        </button>
        <button type="button" role="tab" class="tab-btn" :class="activeTab === 'trash' ? 'active' : ''" :aria-selected="(activeTab === 'trash').toString()" @click="activeTab = 'trash'">
            Sampah ({{ count($trashed) }})
        </button>
    </div>

    {{-- Tab Aktif --}}
    <div x-show="activeTab === 'active'">
        <div class="filter-card" style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-bottom:1.25rem;padding:1rem;background:var(--bg-card);border:1px solid var(--border-color);">
            <input type="search" x-model="search" placeholder="Cari judul atau tim pembuat..." class="form-control" style="flex:1;min-width:200px;">
            <select x-model="category" aria-label="Filter kategori" class="form-control" style="width:auto;min-width:180px;">
                <option value="">Semua Kategori</option>
                @foreach($catList as $cat)
                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select x-model="status" aria-label="Filter status" class="form-control" style="width:auto;min-width:160px;">
                <option value="">Semua Status</option>
                <option value="accepted">Terpublikasi</option>
                <option value="submission">Pending</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>

        <div class="karya-admin-grid">
            @forelse($karyas as $karya)
                <article class="karya-admin-card"
                         data-judul="{{ $karya->judul }}"
                         data-tim="{{ $karya->tim_pembuat }}"
                         data-kategori="{{ $karya->kategori }}"
                         data-status="{{ $karya->status_validasi }}"
                         x-show="matches($el)">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        @if($karya->status_validasi === 'accepted')
                            <span class="status-pill" style="background:#ECFDF3;color:#067647;">Terpublikasi</span>
                        @elseif($karya->status_validasi === 'rejected')
                            <span class="status-pill" style="background:#FEF3F2;color:#B42318;">Ditolak</span>
                        @else
                            <span class="status-pill" style="background:#FEF3C7;color:#92400E;">Pending</span>
                        @endif
                        <span style="font-family:'IBM Plex Mono',monospace;font-size:0.75rem;color:var(--text-muted);">{{ $karya->tahun }}</span>
                    </div>

                    <div>
                        <h3 style="font-size:1.05rem;font-weight:700;color:var(--text-main);line-height:1.35;">{{ $karya->judul }}</h3>
                        <p style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">{{ $karya->tim_pembuat }} · {{ $karya->kategori }}</p>
                    </div>

                    <div style="margin-top:auto;padding-top:0.75rem;border-top:1px solid var(--border-color);display:flex;gap:8px;">
                        @if($karya->status_validasi === 'accepted')
                            <a href="{{ route('karya.public.show', $karya->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="flex:1;justify-content:center;font-size:0.85rem;">
                                <x-icon name="external" style="width:14px;height:14px;" />
                                <span>Lihat Web</span>
                            </a>
                        @else
                            <a href="{{ route('karya.form', $karya->id) }}" class="btn btn-primary" style="flex:1;justify-content:center;font-size:0.85rem;">
                                <span>Validasi</span>
                            </a>
                        @endif

                        <form action="{{ route('karya.destroy', $karya->id) }}" method="POST" class="delete-form" data-name="{{ $karya->judul }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" aria-label="Pindahkan {{ $karya->judul }} ke sampah" style="padding:0.45rem 0.75rem;height:100%;">
                                <x-icon name="trash" style="width:15px;height:15px;" />
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="dashboard-card" style="grid-column:1 / -1;justify-content:center;padding:3rem;">
                    <p style="color:var(--text-muted);">Belum ada karya aktif.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Tab Sampah --}}
    <div x-show="activeTab === 'trash'" x-cloak>
        <div class="karya-admin-grid">
            @forelse($trashed as $karya)
                <article class="karya-admin-card" style="border-style:dashed;border-color:var(--danger);">
                    <span class="status-pill" style="background:#FEF3F2;color:#B42318;width:max-content;">Terhapus</span>
                    <div>
                        <h3 style="font-size:1.05rem;font-weight:700;">{{ $karya->judul }}</h3>
                        <p style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">{{ $karya->tim_pembuat }} · Dihapus {{ $karya->deleted_at ? $karya->deleted_at->format('d M Y') : '' }}</p>
                    </div>
                    <div style="margin-top:auto;display:flex;gap:8px;padding-top:0.75rem;border-top:1px solid var(--border-color);">
                        <form action="{{ route('admin.karya.restore', $karya->id) }}" method="POST" style="flex:1;margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;font-size:0.85rem;">
                                <x-icon name="rotate" style="width:14px;height:14px;" />
                                <span>Pulihkan</span>
                            </button>
                        </form>
                        <form action="{{ route('admin.karya.force-delete', $karya->id) }}" method="POST" class="delete-form" data-name="{{ $karya->judul }} (permanen)" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:0.85rem;">
                                <x-icon name="trash" style="width:14px;height:14px;" />
                                <span>Permanen</span>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="dashboard-card" style="grid-column:1 / -1;justify-content:center;padding:3rem;">
                    <p style="color:var(--text-muted);">Keranjang sampah kosong.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
