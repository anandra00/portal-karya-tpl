@extends('admin.layouts.app')

@section('title', 'Kelola Review')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title" style="font-family:'IBM Plex Serif',serif;">Kelola Review &amp; Rating</h1>
        <p class="page-subtitle">Daftar ulasan pengguna terhadap karya mahasiswa.</p>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Karya</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $rev)
                    <tr>
                        <td><strong>{{ $rev->user->name ?? 'Pengguna dihapus' }}</strong></td>
                        <td>{{ $rev->karya ? Str::limit($rev->karya->judul, 36) : '[Karya telah dihapus]' }}</td>
                        <td style="font-family:'IBM Plex Mono',monospace;">{{ $rev->rating }} / 5</td>
                        <td style="max-width:320px;">{{ Str::limit($rev->comment ?: '-', 60) }}</td>
                        <td style="text-align:right;">
                            <form action="{{ route('admin.review.destroy', $rev->id) }}" method="POST" class="delete-form" data-name="Review oleh {{ $rev->user->name ?? 'Pengguna' }}" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="font-size:0.82rem;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:2.5rem;color:var(--text-muted);">Belum ada review tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
