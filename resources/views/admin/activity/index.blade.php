@extends('admin.layouts.app')

@section('title', 'Activity Log')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 class="page-title">Activity Log (Jejak Audit)</h1>
        <p class="page-subtitle">Daftar semua aktivitas yang tercatat dalam sistem</p>
    </div>
    <form action="{{ route('admin.activity-logs.clear') }}" method="POST" class="delete-form" data-name="Seluruh Jejak Audit Sistem" style="margin: 0;">
        @csrf
        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; border-radius: 2px; display: inline-flex; align-items: center; gap: 6px;">
            <x-icon name="trash" style="width: 16px; height: 16px;" /> Bersihkan Log
        </button>
    </form>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); text-align: left;">
                    <th style="padding: 1rem;">Tipe</th>
                    <th style="padding: 1rem;">Aksi</th>
                    <th style="padding: 1rem;">Deskripsi</th>
                    <th style="padding: 1rem;">Aktor</th>
                    <th style="padding: 1rem; text-align: right;">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem;">
                            <span style="display: inline-flex; align-items: center; background: var(--bg-main); color: var(--text-main); padding: 0.2rem 0.55rem; border: 1px solid var(--border-color); border-radius: 2px; font-family: 'IBM Plex Mono', monospace; font-weight: 500; font-size: 0.78rem;">
                                {{ $log->type }}
                            </span>
                        </td>
                        <td style="padding: 1rem; color: var(--text-main); font-weight: 600;">
                            {{ $log->action }}
                        </td>
                        <td style="padding: 1rem; color: var(--text-muted); max-width: 300px; white-space: normal;">
                            {{ $log->deskripsi }}
                        </td>
                        <td style="padding: 1rem; color: var(--text-main);">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <x-icon name="user" style="width: 15px; height: 15px; color: var(--primary);" />
                                <span>{{ $log->validasi ?? 'Sistem' }}</span>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: right; color: var(--text-muted); font-size: 0.9rem;">
                            {{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
                            <x-icon name="clock" style="width: 36px; height: 36px; margin: 0 auto 0.75rem;" />
                            <p style="margin: 0; font-size: 1rem;">Belum ada aktivitas tercatat.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($logs->hasPages())
    <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: center;">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
