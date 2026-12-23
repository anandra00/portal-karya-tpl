@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Dashboard</h1>
        <p class="page-subtitle">Ringkasan operasional Portal TRPL Sekolah Vokasi IPB University.</p>
    </div>
    @if(Auth::check() && Auth::user()->role === 'superadmin')
        <form action="{{ route('admin.backup') }}" method="POST" style="margin:0;" class="backup-form">
            @csrf
            <button type="submit" class="btn btn-danger" style="padding:0.55rem 1rem;border-radius:2px;">
                <x-icon name="database" style="width:16px;height:16px;" />
                <span>Backup Database</span>
            </button>
        </form>
    @endif
</div>

<div class="card-grid" style="margin-bottom:1.5rem;">
    <div class="dashboard-card" style="border-radius:2px;">
        <div class="card-info">
            <h3>Ajuan Menunggu Validasi</h3>
            <p style="font-family:'IBM Plex Mono',monospace;">{{ $ajuan_karya }}</p>
        </div>
        <a href="{{ route('karya.validasi') }}" class="btn btn-secondary">Tinjau</a>
    </div>

    <div class="dashboard-card" style="border-radius:2px;">
        <div class="card-info">
            <h3>Karya Terpublikasi</h3>
            <p style="font-family:'IBM Plex Mono',monospace;">{{ $karya_terunggah }}</p>
        </div>
        <a href="{{ route('lihatkarya') }}" class="btn btn-secondary">Lihat</a>
    </div>

    <div class="dashboard-card" style="border-radius:2px;">
        <div class="card-info">
            <h3>Total Log Kunjungan</h3>
            <p style="font-family:'IBM Plex Mono',monospace;">{{ $pengunjung }}</p>
        </div>
        <a href="{{ route('lihatpengunjung') }}" class="btn btn-secondary">Lihat</a>
    </div>
</div>

{{-- Telemetri Sistem --}}
<div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;margin-bottom:1.5rem;">
    <h3 style="font-size:1rem;font-weight:700;margin-bottom:1rem;color:var(--text-main);">Status &amp; Lingkungan Sistem</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));gap:1rem;">
        <div style="padding:1rem;border:1px solid var(--border-color);background:var(--bg-main);">
            <div style="display:flex;justify-content:space-between;font-size:0.8rem;margin-bottom:0.5rem;">
                <span style="color:var(--text-muted);font-weight:600;">Penyimpanan Disk</span>
                <span style="font-family:'IBM Plex Mono',monospace;font-weight:600;">
                    {{ $telemetry['disk_available'] ? $telemetry['disk_used_percent'] . '%' : 'N/A' }}
                </span>
            </div>
            @if($telemetry['disk_available'])
                <div style="height:6px;background:var(--border-color);margin-bottom:0.5rem;">
                    <div style="height:100%;width:{{ $telemetry['disk_used_percent'] }}%;background:var(--primary);"></div>
                </div>
            @endif
            <div style="display:flex;justify-content:space-between;font-size:0.75rem;color:var(--text-muted);">
                <span>Terpakai: {{ $telemetry['disk_used'] }}</span>
                <span>Total: {{ $telemetry['disk_total'] }}</span>
            </div>
        </div>

        <div style="padding:1rem;border:1px solid var(--border-color);background:var(--bg-main);">
            <span style="font-size:0.8rem;font-weight:600;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Status Database</span>
            <strong style="font-size:1.05rem;color:{{ $telemetry['db_status'] === 'Connected' ? 'var(--success)' : 'var(--danger)' }};">
                {{ $telemetry['db_status'] === 'Connected' ? 'Terhubung' : 'Terputus' }}
            </strong>
            <span style="display:block;font-size:0.75rem;color:var(--text-muted);margin-top:0.25rem;">Driver aktif: {{ $telemetry['db_driver'] }}</span>
        </div>

        <div style="padding:1rem;border:1px solid var(--border-color);background:var(--bg-main);font-size:0.8rem;">
            <span style="font-weight:600;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Versi Perangkat Lunak</span>
            <div style="display:flex;justify-content:space-between;"><span>Laravel</span><strong style="font-family:'IBM Plex Mono',monospace;">v{{ $telemetry['laravel_version'] }}</strong></div>
            <div style="display:flex;justify-content:space-between;margin-top:2px;"><span>PHP</span><strong style="font-family:'IBM Plex Mono',monospace;">v{{ $telemetry['php_version'] }}</strong></div>
        </div>

        <div style="padding:1rem;border:1px solid var(--border-color);background:var(--bg-main);font-size:0.8rem;">
            <span style="font-weight:600;color:var(--text-muted);display:block;margin-bottom:0.4rem;">Host Server</span>
            <div style="display:flex;justify-content:space-between;"><span>OS</span><strong>{{ $telemetry['server_os'] }}</strong></div>
            <div style="display:flex;justify-content:space-between;margin-top:2px;"><span>Env</span><strong style="text-transform:uppercase;font-family:'IBM Plex Mono',monospace;">{{ $telemetry['laravel_env'] }}</strong></div>
        </div>
    </div>
</div>

{{-- Grafik (Chart.js dibundle lokal) --}}
<div class="admin-charts-grid">
    <div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;">
        <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:1rem;">Trafik Kunjungan (7 Hari)</h3>
        <div style="height:240px;position:relative;"><canvas id="visitorChart"></canvas></div>
    </div>

    <div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;">
        <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:1rem;">Karya per Kategori</h3>
        @if(count($karya_by_kategori) > 0)
            <div style="height:240px;position:relative;"><canvas id="categoryChart"></canvas></div>
        @else
            <p style="font-size:0.85rem;color:var(--text-muted);padding:3rem 0;text-align:center;">Belum ada karya terpublikasi.</p>
        @endif
    </div>

    <div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;">
        <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:1rem;">Browser Pengunjung</h3>
        @if(count($visitor_devices['browsers'] ?? []) > 0)
            <div style="height:240px;position:relative;"><canvas id="browserChart"></canvas></div>
        @else
            <p style="font-size:0.85rem;color:var(--text-muted);padding:3rem 0;text-align:center;">Belum ada data browser.</p>
        @endif
    </div>

    <div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;">
        <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:1rem;">Perangkat Pengunjung</h3>
        @if(count($visitor_devices['devices'] ?? []) > 0)
            <div style="height:240px;position:relative;"><canvas id="deviceChart"></canvas></div>
        @else
            <p style="font-size:0.85rem;color:var(--text-muted);padding:3rem 0;text-align:center;">Belum ada data perangkat.</p>
        @endif
    </div>
</div>

{{-- Tabel Terbaru & Aktivitas --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:1.25rem;">
    <div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 style="font-size:0.95rem;font-weight:700;">Ajuan &amp; Karya Terbaru</h3>
            <a href="{{ route('karya.index') }}" style="font-size:0.8rem;color:var(--primary);font-weight:600;text-decoration:none;">Semua</a>
        </div>
        <div class="table-responsive">
            <table style="width:100%;border-collapse:collapse;font-size:0.875rem;">
                <thead>
                    <tr style="border-bottom:1.5px solid var(--text-main);color:var(--text-muted);text-align:left;">
                        <th style="padding:0.5rem 0.4rem;">Judul</th>
                        <th style="padding:0.5rem 0.4rem;text-align:right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latest_karyas as $k)
                        <tr style="border-bottom:1px solid var(--border-color);">
                            <td style="padding:0.65rem 0.4rem;">
                                <div style="font-weight:600;">{{ Str::limit($k->judul, 36) }}</div>
                                <small style="color:var(--text-muted);">{{ $k->tim_pembuat }} · {{ $k->kategori }}</small>
                            </td>
                            <td style="padding:0.65rem 0.4rem;text-align:right;white-space:nowrap;">
                                @if($k->status_validasi === 'accepted')
                                    <span style="color:#067647;font-size:0.75rem;font-weight:700;">Diterima</span>
                                @elseif($k->status_validasi === 'rejected')
                                    <span style="color:#B42318;font-size:0.75rem;font-weight:700;">Ditolak</span>
                                @else
                                    <span style="color:#B54708;font-size:0.75rem;font-weight:700;">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" style="text-align:center;padding:1.5rem;color:var(--text-muted);">Belum ada karya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="dashboard-card" style="display:block;min-height:auto;border-radius:2px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 style="font-size:0.95rem;font-weight:700;">Jejak Aktivitas</h3>
            <a href="{{ route('activity-logs.index') }}" style="font-size:0.8rem;color:var(--primary);font-weight:600;text-decoration:none;">Semua Log</a>
        </div>
        @forelse($latest_activities as $log)
            <div style="padding:0.65rem 0;border-bottom:1px solid var(--border-color);font-size:0.85rem;">
                <div style="display:flex;justify-content:space-between;gap:8px;">
                    <strong>{{ $log->action }}</strong>
                    <span style="font-size:0.75rem;color:var(--text-muted);">{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}</span>
                </div>
                <p style="margin:2px 0;color:var(--text-muted);">{{ $log->deskripsi }}</p>
            </div>
        @empty
            <p style="text-align:center;padding:1.5rem;color:var(--text-muted);font-size:0.875rem;">Belum ada aktivitas tercatat.</p>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.backup-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Backup Database',
                    text: 'Unduh salinan basis data aktif sekarang?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#1E3A8A',
                    cancelButtonColor: '#4B5565',
                    confirmButtonText: 'Ya, Unduh Backup',
                    cancelButtonText: 'Batal'
                }).then(function (r) {
                    if (r.isConfirmed) form.submit();
                });
            } else {
                form.submit();
            }
        });
    });

    if (!window.Chart) return;
    var palette = ['#1E3A8A', '#C41661', '#101B36', '#067647', '#B54708', '#4B5565'];

    var visitorData = @json($kunjungan_harian);
    var vEl = document.getElementById('visitorChart');
    if (vEl && visitorData.length) {
        new window.Chart(vEl, {
            type: 'line',
            data: {
                labels: visitorData.map(function (i) { return i.label; }),
                datasets: [{
                    label: 'Kunjungan',
                    data: visitorData.map(function (i) { return i.count; }),
                    borderColor: '#1E3A8A',
                    backgroundColor: 'rgba(30, 58, 138, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.25
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    var katData = @json($karya_by_kategori);
    var kEl = document.getElementById('categoryChart');
    if (kEl && katData.length) {
        new window.Chart(kEl, {
            type: 'doughnut',
            data: {
                labels: katData.map(function (i) { return i.kategori; }),
                datasets: [{ data: katData.map(function (i) { return i.count; }), backgroundColor: palette }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    }

    var browsers = @json($visitor_devices['browsers'] ?? []);
    var bEl = document.getElementById('browserChart');
    if (bEl && Object.keys(browsers).length) {
        new window.Chart(bEl, {
            type: 'bar',
            data: {
                labels: Object.keys(browsers),
                datasets: [{ label: 'Kunjungan', data: Object.values(browsers), backgroundColor: '#1E3A8A' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    var devices = @json($visitor_devices['devices'] ?? []);
    var dEl = document.getElementById('deviceChart');
    if (dEl && Object.keys(devices).length) {
        new window.Chart(dEl, {
            type: 'doughnut',
            data: {
                labels: Object.keys(devices),
                datasets: [{ data: Object.values(devices), backgroundColor: ['#101B36', '#C41661', '#1E3A8A'] }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    }
});
</script>
@endpush
