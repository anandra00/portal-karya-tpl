@extends('admin.layouts.app')

@section('title', 'Kelola Dosen')

@push('styles')
<style>
    .dosen-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr)); gap: 1rem; }
    .dosen-row-card { background: var(--bg-card); border: 1px solid var(--border-color); padding: 1.25rem; display: flex; flex-direction: column; gap: 1rem; }
    .dosen-top { display: flex; gap: 1rem; align-items: flex-start; }
    .dosen-photo { width: 64px; height: 80px; object-fit: cover; object-position: top; border: 1px solid var(--border-color); background: var(--bg-main); flex-shrink: 0; }
    .dosen-init { width: 64px; height: 80px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color); background: var(--bg-main); font-family: 'IBM Plex Serif', serif; font-weight: 700; font-size: 1.25rem; color: var(--text-main); flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Kelola Dosen</h1>
        <p class="page-subtitle">Direktori dosen Program Studi TRPL Sekolah Vokasi IPB University.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="openModalDosen()">
        <x-icon name="plus" style="width:16px;height:16px;" />
        <span>Tambah Dosen</span>
    </button>
</div>

<div class="dosen-grid">
    @forelse($dosens as $dosen)
        @php
            $fotoUrl = null;
            if ($dosen->foto && is_file(public_path('storage/' . $dosen->foto))) {
                $fotoUrl = asset('storage/' . $dosen->foto);
            } elseif ($dosen->foto && is_file(public_path('images/' . basename($dosen->foto)))) {
                $fotoUrl = asset('images/' . basename($dosen->foto));
            }
            $init = strtoupper(substr(preg_replace('/^(Dr\.|Dra\.|Ir\.|Prof\.)\s*/i', '', $dosen->nama), 0, 2));
        @endphp
        <article class="dosen-row-card">
            <div class="dosen-top">
                @if($fotoUrl)
                    <img src="{{ $fotoUrl }}" class="dosen-photo" alt="Foto {{ $dosen->nama }}">
                @else
                    <div class="dosen-init" aria-hidden="true">{{ $init }}</div>
                @endif
                <div style="min-width:0;flex:1;">
                    <h3 style="font-size:1rem;font-weight:700;line-height:1.35;color:var(--text-main);">{{ $dosen->nama }}</h3>
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-top:3px;">{{ $dosen->prodi }}</p>
                    @if($dosen->research_interest)
                        <p style="font-size:0.78rem;color:var(--text-muted);margin-top:6px;line-height:1.4;">{{ $dosen->research_interest }}</p>
                    @endif
                </div>
            </div>

            <div style="margin-top:auto;padding-top:0.75rem;border-top:1px solid var(--border-color);display:flex;gap:8px;">
                <a href="{{ route('dosen.show', $dosen->id) }}" class="btn btn-secondary" style="font-size:0.82rem;">Detail</a>
                <button type="button"
                        class="btn btn-secondary btn-edit-dosen"
                        data-dosen="{{ json_encode(['id' => $dosen->id, 'nama' => $dosen->nama, 'prodi' => $dosen->prodi, 'research_interest' => $dosen->research_interest]) }}"
                        style="flex:1;justify-content:center;font-size:0.82rem;">
                    Edit
                </button>
                <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" class="delete-form" data-name="{{ $dosen->nama }}" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="font-size:0.82rem;">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="dashboard-card" style="grid-column:1 / -1;justify-content:center;padding:3rem;">
            <p style="color:var(--text-muted);">Belum ada data dosen.</p>
        </div>
    @endforelse
</div>

<p style="margin-top:1rem;font-size:0.8rem;color:var(--text-muted);">
    Catatan: Kolom NIP dan email belum tersedia pada tabel <code>dosens</code> saat ini, sehingga tidak ditampilkan di formulir agar tidak ada data yang gagal tersimpan.
</p>

{{-- Modal Tambah/Edit Dosen --}}
<div class="modal-overlay" id="modalDosen" role="dialog" aria-modal="true" aria-labelledby="modalDosenTitle">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title" id="modalDosenTitle">Tambah Dosen</h3>
            <button type="button" class="close-modal" onclick="closeModalDosen()" aria-label="Tutup dialog">&times;</button>
        </div>
        <form id="formDosen" method="POST" action="{{ route('dosen.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formDosenMethod" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="dosen_nama">Nama Dosen *</label>
                    <input type="text" name="nama" id="dosen_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="dosen_prodi">Program Studi *</label>
                    <input type="text" name="prodi" id="dosen_prodi" class="form-control" value="Teknologi Rekayasa Perangkat Lunak" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="dosen_research_interest">Bidang Riset (pisahkan dengan koma)</label>
                    <input type="text" name="research_interest" id="dosen_research_interest" class="form-control" placeholder="Contoh: Rekayasa Perangkat Lunak, UI/UX">
                </div>
                <div class="form-group">
                    <label class="form-label" for="dosen_foto">Foto Dosen (JPG/PNG/WebP, maks 2 MB)</label>
                    <input type="file" name="foto" id="dosen_foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModalDosen()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    var modalDosen = document.getElementById('modalDosen');
    var formDosen = document.getElementById('formDosen');
    var modalTitle = document.getElementById('modalDosenTitle');
    var methodInput = document.getElementById('formDosenMethod');

    function openModalDosen(dosen) {
        if (dosen) {
            modalTitle.textContent = 'Edit Dosen';
            formDosen.action = '/admin/dosen/' + encodeURIComponent(dosen.id);
            methodInput.value = 'PUT';
            document.getElementById('dosen_nama').value = dosen.nama || '';
            document.getElementById('dosen_prodi').value = dosen.prodi || '';
            document.getElementById('dosen_research_interest').value = dosen.research_interest || '';
        } else {
            modalTitle.textContent = 'Tambah Dosen';
            formDosen.action = @json(route('dosen.store'));
            methodInput.value = 'POST';
            formDosen.reset();
        }
        modalDosen.classList.add('show');
    }

    function closeModalDosen() {
        modalDosen.classList.remove('show');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-edit-dosen').forEach(function (btn) {
            btn.addEventListener('click', function () {
                try {
                    openModalDosen(JSON.parse(this.dataset.dosen));
                } catch (e) {}
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModalDosen();
        });
    });
</script>
@endpush
@endsection
