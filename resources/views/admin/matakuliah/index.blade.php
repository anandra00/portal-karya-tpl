@extends('admin.layouts.app')

@section('title', 'Kelola Mata Kuliah')

@push('styles')
<style>
    .sem-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 1.25rem; }
    .sem-tab { background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-muted); padding: 0.55rem 1rem; font-family: 'IBM Plex Mono', monospace; font-size: 0.85rem; cursor: pointer; border-radius: 2px; }
    .sem-tab.active { background: var(--text-main); color: #fff; border-color: var(--text-main); border-bottom: 3px solid var(--accent); }
</style>
@endpush

@section('content')
<div x-data="{ sem: 1 }">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Mata Kuliah</h1>
            <p class="page-subtitle">Kelola kurikulum per semester.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openModalMatkul()">
            <x-icon name="plus" style="width:16px;height:16px;" />
            <span>Tambah Mata Kuliah</span>
        </button>
    </div>

    <div class="sem-tabs" role="tablist" aria-label="Pilih semester">
        @for($i = 1; $i <= 8; $i++)
            <button type="button" role="tab" class="sem-tab" :class="sem === {{ $i }} ? 'active' : ''" :aria-selected="(sem === {{ $i }}).toString()" @click="sem = {{ $i }}">
                S0{{ $i }}
            </button>
        @endfor
    </div>

    @for($semester = 1; $semester <= 8; $semester++)
        @php
            $semesterData = $matakuliahs->where('semester', $semester);
        @endphp
        <div x-show="sem === {{ $semester }}" @if($semester !== 1) x-cloak @endif class="table-container">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS (T-P)</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semesterData as $mk)
                            <tr>
                                <td style="font-family:'IBM Plex Mono',monospace;font-weight:500;">{{ $mk->kode_matkul }}</td>
                                <td>{{ $mk->nama_matkul }}</td>
                                <td style="font-family:'IBM Plex Mono',monospace;">{{ $mk->sks_teori }}T - {{ $mk->sks_praktik }}P</td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex;gap:6px;">
                                        <button type="button"
                                                class="btn btn-secondary btn-edit-mk"
                                                data-mk="{{ json_encode(['id' => $mk->id, 'kode_matkul' => $mk->kode_matkul, 'nama_matkul' => $mk->nama_matkul, 'sks_teori' => $mk->sks_teori, 'sks_praktik' => $mk->sks_praktik, 'semester' => $mk->semester]) }}"
                                                style="font-size:0.82rem;">Edit</button>
                                        <form action="{{ route('admin.matakuliah.destroy', $mk->id) }}" method="POST" class="delete-form" data-name="{{ $mk->nama_matkul }}" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" style="font-size:0.82rem;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted);">Belum ada mata kuliah pada Semester {{ $semester }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endfor
</div>

<div class="modal-overlay" id="modalMatkul" role="dialog" aria-modal="true" aria-labelledby="modalMatkulTitle">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title" id="modalMatkulTitle">Tambah Mata Kuliah</h3>
            <button type="button" class="close-modal" onclick="closeModalMatkul()" aria-label="Tutup dialog">&times;</button>
        </div>
        <form id="formMatkul" method="POST" action="{{ route('admin.matakuliah.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMatkulMethod" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="mk_kode">Kode Mata Kuliah *</label>
                    <input type="text" name="kode_matkul" id="mk_kode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="mk_nama">Nama Mata Kuliah *</label>
                    <input type="text" name="nama_matkul" id="mk_nama" class="form-control" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                    <div class="form-group">
                        <label class="form-label" for="mk_teori">SKS Teori *</label>
                        <input type="number" name="sks_teori" id="mk_teori" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="mk_praktik">SKS Praktik *</label>
                        <input type="number" name="sks_praktik" id="mk_praktik" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="mk_semester">Semester *</label>
                    <select name="semester" id="mk_semester" class="form-control" required>
                        @for($s = 1; $s <= 8; $s++)
                            <option value="{{ $s }}">Semester {{ $s }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModalMatkul()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    var modalMatkul = document.getElementById('modalMatkul');
    var formMatkul = document.getElementById('formMatkul');
    var titleMk = document.getElementById('modalMatkulTitle');
    var methodMk = document.getElementById('formMatkulMethod');

    function openModalMatkul(mk) {
        if (mk) {
            titleMk.textContent = 'Edit Mata Kuliah';
            formMatkul.action = '/admin/matakuliah/' + encodeURIComponent(mk.id);
            methodMk.value = 'PUT';
            document.getElementById('mk_kode').value = mk.kode_matkul || '';
            document.getElementById('mk_nama').value = mk.nama_matkul || '';
            document.getElementById('mk_teori').value = mk.sks_teori ?? 0;
            document.getElementById('mk_praktik').value = mk.sks_praktik ?? 0;
            document.getElementById('mk_semester').value = mk.semester || 1;
        } else {
            titleMk.textContent = 'Tambah Mata Kuliah';
            formMatkul.action = @json(route('admin.matakuliah.store'));
            methodMk.value = 'POST';
            formMatkul.reset();
        }
        modalMatkul.classList.add('show');
    }

    function closeModalMatkul() {
        modalMatkul.classList.remove('show');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-edit-mk').forEach(function (btn) {
            btn.addEventListener('click', function () {
                try {
                    openModalMatkul(JSON.parse(this.dataset.mk));
                } catch (e) {}
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModalMatkul();
        });
    });
</script>
@endpush
@endsection
