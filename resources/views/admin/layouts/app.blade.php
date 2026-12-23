<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Portal TRPL SV IPB</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logotpl.png') }}">

    <script>
        (function () {
            try {
                if (localStorage.getItem('theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/js/admin.js'])
    <link rel="stylesheet" href="{{ asset('css/admin/unified.css') }}">
    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        @include('admin.partials.sidebar')
        <div class="sidebar-overlay" id="sidebar-overlay"></div>

        <div class="admin-main">
            @include('admin.partials.navbar')

            <main class="content-wrapper">
                @if(session('success'))
                    <div role="status" class="admin-alert admin-alert-success">
                        <x-icon name="check" style="width:16px;height:16px;flex-shrink:0;" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="admin-alert admin-alert-error">
                        <x-icon name="alert" style="width:16px;height:16px;flex-shrink:0;" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="admin-alert admin-alert-error" style="display:block;">
                        <strong style="display:block;margin-bottom:4px;">Periksa kembali isian berikut:</strong>
                        <ul style="margin:0;padding-left:1.25rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer">
                <p>&copy; {{ date('Y') }} Program Studi TRPL, Sekolah Vokasi IPB University.</p>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var menuToggle = document.getElementById('menu-toggle');
            var sidebar = document.querySelector('.admin-sidebar');
            var overlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                if (sidebar) sidebar.classList.toggle('show');
                if (overlay) overlay.classList.toggle('show');
            }

            if (menuToggle) menuToggle.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);

            // Konfirmasi hapus aman (menggunakan text, bukan html mentah untuk mencegah Stored XSS)
            document.querySelectorAll('.delete-form').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var itemName = this.getAttribute('data-name') || 'data ini';
                    if (window.Swal) {
                        window.Swal.fire({
                            title: 'Konfirmasi Hapus',
                            text: 'Apakah Anda yakin ingin menghapus "' + itemName + '"? Tindakan ini mungkin tidak dapat dibatalkan.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#B42318',
                            cancelButtonColor: '#4B5565',
                            confirmButtonText: 'Ya, Hapus',
                            cancelButtonText: 'Batal',
                            reverseButtons: true
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    } else if (window.confirm('Hapus "' + itemName + '"?')) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
