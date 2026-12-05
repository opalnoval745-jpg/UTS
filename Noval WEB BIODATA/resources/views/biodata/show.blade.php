@extends('layouts.app')

@section('title', 'Detail '.$biodata->nama_lengkap)

@section('content')
<div class="page-topbar">
    <a href="{{ route('biodata.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5M10 7l-5 5 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Kembali ke daftar
    </a>
    <div class="page-topbar-actions">
        <a href="{{ route('biodata.edit', $biodata) }}" class="button button-secondary">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 16.5V20h3.5L19 8.5 15.5 5 4 16.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m13.5 7 3.5 3.5" stroke="currentColor" stroke-width="1.7"/></svg>
            Edit biodata
        </a>
        <button type="button" class="button button-danger-ghost"
            data-delete-url="{{ route('biodata.destroy', $biodata) }}"
            data-delete-name="{{ $biodata->nama_lengkap }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M9 7V4.8c0-.4.4-.8.8-.8h4.4c.4 0 .8.4.8.8V7M6.5 7l.8 11.4c.1.9.8 1.6 1.7 1.6h6c.9 0 1.6-.7 1.7-1.6L17.5 7M10 11v5M14 11v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            Hapus
        </button>
    </div>
</div>

<section class="profile-hero">
    <div class="profile-cover" aria-hidden="true">
        <span class="cover-orbit orbit-one"></span>
        <span class="cover-orbit orbit-two"></span>
        <span class="cover-lines"></span>
    </div>
    <div class="profile-main">
        <div class="profile-photo">
            @if ($biodata->foto)
                <img src="{{ asset('storage/'.$biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}">
            @else
                <div class="photo-placeholder">
                    <span>{{ $biodata->inisial }}</span>
                </div>
            @endif
        </div>
        <div class="profile-identity">
            <div class="badge-row">
                <span class="badge badge-primary">{{ $biodata->program_studi }}</span>
                <span class="badge">{{ $biodata->program_studi_label }}</span>
                <span class="badge badge-gender {{ $biodata->jenis_kelamin === 'L' ? 'gender-male' : 'gender-female' }}">
                    {{ $biodata->jenis_kelamin_label }}
                </span>
            </div>
            <h1>{{ $biodata->nama_lengkap }}</h1>
            <p class="profile-nim">NIM <strong>{{ $biodata->nim }}</strong></p>
        </div>
        <div class="profile-stamp">
            <span>Terdaftar</span>
            <strong>{{ $biodata->created_at->translatedFormat('M Y') }}</strong>
        </div>
    </div>
</section>

<div class="detail-grid">
    <div class="detail-main">
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <p class="eyebrow">Identitas</p>
                    <h2>Data akademik</h2>
                </div>
                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 4 3 8.5 12 13l9-4.5L12 4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M6.5 10.5v4.2c0 1.4 2.5 3.3 5.5 3.3s5.5-1.9 5.5-3.3v-4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
            </div>
            <dl class="detail-list">
                <div>
                    <dt>Nomor Induk Mahasiswa</dt>
                    <dd>{{ $biodata->nim }}</dd>
                </div>
                <div>
                    <dt>Program studi</dt>
                    <dd>{{ $biodata->program_studi_label }} <span class="muted">({{ $biodata->program_studi }})</span></dd>
                </div>
                <div>
                    <dt>Jenis kelamin</dt>
                    <dd>{{ $biodata->jenis_kelamin_label }}</dd>
                </div>
                <div>
                    <dt>Tanggal lahir</dt>
                    <dd>{{ $biodata->tanggal_lahir->translatedFormat('d F Y') }}</dd>
                </div>
            </dl>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <p class="eyebrow">Kontak</p>
                    <h2>Informasi pribadi</h2>
                </div>
                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M7 4h2.2l1.2 4-1.6 1.2a12.3 12.3 0 0 0 6 6l1.2-1.6 4 1.2V17a2 2 0 0 1-2 2C10.6 19 5 13.4 5 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                </span>
            </div>
            <dl class="detail-list">
                <div>
                    <dt>Nomor HP / WhatsApp</dt>
                    <dd><a href="tel:{{ $biodata->no_hp }}" class="inline-link">{{ $biodata->no_hp }}</a></dd>
                </div>
                <div class="detail-span">
                    <dt>Alamat domisili</dt>
                    <dd>{{ $biodata->alamat }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <aside class="detail-aside">
        <section class="panel account-panel">
            <p class="eyebrow">Pemilik data</p>
            <div class="account-person">
                <span class="user-avatar user-avatar-lg">{{ mb_strtoupper(mb_substr($biodata->user->name ?? 'M', 0, 1)) }}</span>
                <div>
                    <strong>{{ $biodata->user->name ?? 'Tidak diketahui' }}</strong>
                    <small>{{ $biodata->user->email ?? '-' }}</small>
                </div>
            </div>
            <div class="account-note">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 4.5 6.3v5.2c0 4.3 3 8.2 7.5 9.5 4.5-1.3 7.5-5.2 7.5-9.5V6.3L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Data hanya dapat diakses oleh pengguna yang sudah terautentikasi.</span>
            </div>
        </section>

        <section class="panel timeline-panel">
            <p class="eyebrow">Riwayat data</p>
            <div class="timeline-item">
                <span class="timeline-dot"></span>
                <div>
                    <small>Terakhir diperbarui</small>
                    <strong>{{ $biodata->updated_at->translatedFormat('d M Y, H:i') }} WIB</strong>
                </div>
            </div>
            <div class="timeline-item">
                <span class="timeline-dot timeline-dot-muted"></span>
                <div>
                    <small>Ditambahkan pada</small>
                    <strong>{{ $biodata->created_at->translatedFormat('d M Y, H:i') }} WIB</strong>
                </div>
            </div>
        </section>
    </aside>
</div>
@endsection
