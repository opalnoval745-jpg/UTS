@extends('layouts.guest')

@section('title', 'Masuk ke Portal')

@section('content')
<div class="login-page">
    <section class="login-story" aria-label="Tentang portal">
        <div class="story-grid" aria-hidden="true"></div>
        <div class="story-top">
            <a class="brand brand-light" href="{{ route('login') }}">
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
            <span class="story-badge">
                <span class="badge-dot"></span>
                Sistem Akademik
            </span>
        </div>

        <div class="story-content">
            <p class="eyebrow eyebrow-light">Profil Mahasiswa Terpadu</p>
            <h1>Satu portal untuk seluruh <em>data akademikmu.</em></h1>
            <p class="story-lead">Kelola biodata, foto profil, dan informasi kontak mahasiswa Diploma III dalam satu ruang yang aman dan mudah digunakan.</p>

            <ul class="feature-list">
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 4.5 6.3v5.2c0 4.3 3 8.2 7.5 9.5 4.5-1.3 7.5-5.2 7.5-9.5V6.3L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span><strong>Autentikasi aman</strong><small>Password terenkripsi dengan hashing Laravel.</small></span>
                </li>
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5v-9Z" stroke="currentColor" stroke-width="1.7"/><circle cx="9.5" cy="10.5" r="2" stroke="currentColor" stroke-width="1.7"/><path d="M7 15.5c.4-1.2 1.3-1.8 2.5-1.8s2.1.6 2.5 1.8M14.5 9.5H17M14.5 12.5H17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    </span>
                    <span><strong>Data selalu rapi</strong><small>Validasi lengkap dan riwayat data yang terstruktur.</small></span>
                </li>
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" stroke="currentColor" stroke-width="1.7"/><path d="M12 7.5v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    </span>
                    <span><strong>Akses kapan saja</strong><small>Buka portal dari perangkat apa pun, di mana pun.</small></span>
                </li>
            </ul>
        </div>

        <div class="story-bottom">
            <div class="story-avatars" aria-hidden="true">
                <span>N</span><span>S</span><span>B</span><span>+</span>
            </div>
            <p>Digunakan oleh mahasiswa Diploma III untuk pengelolaan profil akademik.</p>
        </div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <div class="login-heading">
                <span class="mobile-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M6.5 11.3v4.2c0 1.3 2.5 3 5.5 3s5.5-1.7 5.5-3v-4.2M21 9.5v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <p class="eyebrow">Selamat datang kembali</p>
                <h2>Masuk ke akunmu</h2>
                <p>Gunakan email atau NIM yang terdaftar untuk mengakses portal biodata.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <span class="alert-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <div><p>{{ session('success') }}</p></div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <span class="alert-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 8v5M12 16.5v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M10.3 4.6 3.5 16.4A2 2 0 0 0 5.2 19h13.6a2 2 0 0 0 1.7-2.6L13.7 4.6a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                    </span>
                    <div>
                        <strong>Login belum berhasil</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="login-form">
                @csrf
                <div class="field">
                    <label for="login">Email atau NIM</label>
                    <div class="input-shell">
                        <span class="input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 6.5A1.5 1.5 0 0 1 5.5 5h13A1.5 1.5 0 0 1 20 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.7"/><path d="m4.5 7 7.5 5.5L19.5 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <input type="text" name="login" id="login" value="{{ old('login') }}" placeholder="nama@email.com atau 22010001" autocomplete="username" autofocus class="@error('login') is-invalid @enderror">
                    </div>
                    @error('login')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <div class="label-row">
                        <label for="password">Password</label>
                        <span class="label-hint">Minimal 8 karakter</span>
                    </div>
                    <div class="input-shell">
                        <span class="input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4.5" y="10" width="15" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7.5a4 4 0 0 1 8 0V10M12 14v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <input type="password" name="password" id="password" placeholder="Masukkan password" autocomplete="current-password" class="@error('password') is-invalid @enderror">
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Tampilkan password">
                            <svg class="eye-open" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3.5 12S6.7 6.5 12 6.5 20.5 12 20.5 12 17.3 17.5 12 17.5 3.5 12 3.5 12Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg>
                            <svg class="eye-closed" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m4 4 16 16M9.9 7.1A9.7 9.7 0 0 1 12 6.5c5.3 0 8.5 5.5 8.5 5.5a15.6 15.6 0 0 1-2.2 2.7M6.4 8.5A15.7 15.7 0 0 0 3.5 12S6.7 17.5 12 17.5c1.5 0 2.8-.4 3.9-1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M10.1 10.1a2.5 2.5 0 0 0 3.4 3.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="check-row">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span class="custom-check" aria-hidden="true"></span>
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="button button-primary button-block button-lg">
                    Masuk ke portal
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M14 7l5 5-5 5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>

            <div class="demo-box">
                <div class="demo-title">
                    <span class="badge-dot"></span>
                    <strong>Akun demo</strong>
                </div>
                <p>Gunakan salah satu akun berikut untuk mencoba aplikasi.</p>
                <button type="button" class="demo-account" data-demo-login="nopal@example.com" data-demo-password="password">
                    <span><strong>nopal@example.com</strong><small>Password: password</small></span>
                    <span class="demo-fill">Isi otomatis</span>
                </button>
            </div>

            <p class="login-footer">Dengan masuk, Anda menyetujui penggunaan data untuk keperluan akademik.</p>
        </div>
    </section>
</div>
@endsection
