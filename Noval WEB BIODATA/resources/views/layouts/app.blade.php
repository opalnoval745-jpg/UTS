<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#103d33">
    <meta name="description" content="Portal pengelolaan biodata mahasiswa Diploma III dengan autentikasi dan CRUD Laravel.">
    <title>@yield('title', 'Portal Biodata Mahasiswa') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="app-body">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="shell nav-shell">
            <a class="brand" href="{{ route('biodata.index') }}" aria-label="Portal Biodata Mahasiswa">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M6.5 11.3v4.2c0 1.3 2.5 3 5.5 3s5.5-1.7 5.5-3v-4.2M21 9.5v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong>Portal Biodata</strong>
                    <small>Diploma III</small>
                </span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('biodata.index') }}" @class(['nav-link', 'active' => request()->routeIs('biodata.*')])>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.7"/>
                        <circle cx="9" cy="10" r="2" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M6.8 16c.5-1.4 1.2-2 2.2-2s1.7.6 2.2 2M14 9h3M14 12h3M14 15h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    Biodata
                </a>
            </nav>

            <div class="nav-user">
                <div class="user-chip">
                    <span class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="user-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="icon-button" type="submit" title="Keluar dari portal" aria-label="Keluar dari portal">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M15 8.5V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2v-2.5M10 12h10M17 9l3 3-3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main id="main-content" class="shell page-shell">
        @if (session('success'))
            <div class="alert alert-success flash-message" role="status">
                <span class="alert-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <strong>Berhasil</strong>
                    <p>{{ session('success') }}</p>
                </div>
                <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <span class="alert-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 8v5M12 16.5v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M10.3 4.6 3.5 16.4A2 2 0 0 0 5.2 19h13.6a2 2 0 0 0 1.7-2.6L13.7 4.6a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <strong>Periksa kembali isian Anda</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="shell footer-shell">
            <span>&copy; {{ date('Y') }} Portal Biodata Mahasiswa · Diploma III</span>
            <span>Dibangun dengan Laravel &amp; MySQL</span>
        </div>
    </footer>

    <dialog id="delete-dialog" class="modal-dialog" aria-labelledby="delete-title">
        <div class="modal-card">
            <div class="modal-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 7h16M9 7V4.8c0-.4.4-.8.8-.8h4.4c.4 0 .8.4.8.8V7M6.5 7l.8 11.4c.1.9.8 1.6 1.7 1.6h6c.9 0 1.6-.7 1.7-1.6L17.5 7M10 11v5M14 11v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 id="delete-title">Hapus biodata?</h2>
            <p>Tindakan ini permanen. Data <strong data-delete-name>mahasiswa</strong> beserta foto profilnya akan dihapus dari sistem.</p>
            <form id="delete-form" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="button button-ghost" data-close-dialog>Batal</button>
                    <button type="submit" class="button button-danger">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 7h14M9 7V5h6v2M7 7l.7 11h8.6L17 7M10 11v4M14 11v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Ya, hapus
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
