<aside class="admin-sidebar" aria-label="Menu panel admin">
    <div class="sidebar-header">
        <img src="{{ asset('images/logotpl.png') }}" alt="Logo TRPL" class="logo">
        <h2>Portal TRPL</h2>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <x-icon name="dashboard" class="w-4 h-4" />
            <span>Dashboard</span>
        </a>
        <a href="{{ route('karya.index') }}" class="{{ request()->routeIs('karya.*') && !request()->routeIs('karya.validasi') && !request()->routeIs('karya.form') ? 'active' : '' }}">
            <x-icon name="folder" class="w-4 h-4" />
            <span>Kelola Karya</span>
        </a>
        <a href="{{ route('karya.validasi') }}" class="{{ request()->routeIs('karya.validasi', 'karya.form') ? 'active' : '' }}">
            <x-icon name="check" class="w-4 h-4" />
            <span>Validasi Konten</span>
        </a>
        <a href="{{ route('dosen.index') }}" class="{{ request()->routeIs('dosen.*') ? 'active' : '' }}">
            <x-icon name="users" class="w-4 h-4" />
            <span>Dosen</span>
        </a>
        <a href="{{ route('admin.berita.index') }}" class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <x-icon name="book" class="w-4 h-4" />
            <span>Berita</span>
        </a>
        <a href="{{ route('admin.matakuliah.index') }}" class="{{ request()->routeIs('admin.matakuliah.*') ? 'active' : '' }}">
            <x-icon name="file-pdf" class="w-4 h-4" />
            <span>Mata Kuliah</span>
        </a>
        <a href="{{ route('admin.review.index') }}" class="{{ request()->routeIs('admin.review.*') ? 'active' : '' }}">
            <x-icon name="message" class="w-4 h-4" />
            <span>Kelola Review</span>
        </a>
        <a href="{{ route('info-prodi.index') }}" class="{{ request()->routeIs('info-prodi.*') ? 'active' : '' }}">
            <x-icon name="info" class="w-4 h-4" />
            <span>Info Prodi</span>
        </a>
        <a href="{{ route('lihatpengunjung') }}" class="{{ request()->routeIs('lihatpengunjung') ? 'active' : '' }}">
            <x-icon name="activity" class="w-4 h-4" />
            <span>Pengunjung</span>
        </a>
        <a href="{{ route('activity-logs.index') }}" class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
            <x-icon name="clock" class="w-4 h-4" />
            <span>Jejak Audit</span>
        </a>

        @if(Auth::check() && Auth::user()->role === 'superadmin')
            <a href="{{ route('admin.list') }}" class="{{ request()->routeIs('admin.list', 'admin.create') ? 'active' : '' }}">
                <x-icon name="shield" class="w-4 h-4" />
                <span>Kelola Admin</span>
            </a>
        @endif
    </nav>
</aside>
