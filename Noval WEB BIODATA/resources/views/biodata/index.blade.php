@extends('layouts.app')

@section('title', 'Daftar Biodata Mahasiswa')

@section('content')
<section class="page-heading">
    <div class="page-heading-copy">
        <p class="eyebrow">Manajemen data akademik</p>
        <h1>Biodata Mahasiswa</h1>
        <p>Kelola profil, informasi kontak, dan foto mahasiswa Diploma III dalam satu tempat.</p>
    </div>
    <a href="{{ route('biodata.create') }}" class="button button-primary">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
        Tambah Biodata
    </a>
</section>

<section class="stats-grid" aria-label="Ringkasan data">
    <article class="stat-card stat-card-dark">
        <div class="stat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 11a3 3 0 0 0 0-6M20 19v-1.5a3.4 3.4 0 0 0-2-3.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        </div>
        <div class="stat-copy">
            <span>Total mahasiswa</span>
            <strong>{{ number_format($stats['total'], 0, ',', '.') }}</strong>
        </div>
        <span class="stat-note">Profil terdaftar</span>
    </article>

    <article class="stat-card">
        <div class="stat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.7"/><path d="M4.5 20c.7-3.8 3.7-6 7.5-6s6.8 2.2 7.5 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        </div>
        <div class="stat-copy">
            <span>Mahasiswa putra</span>
            <strong>{{ number_format($stats['putra'], 0, ',', '.') }}</strong>
        </div>
        <span class="stat-note">Jenis kelamin L</span>
    </article>

    <article class="stat-card">
        <div class="stat-icon stat-icon-warm" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.7"/><path d="M4.5 20c.7-3.8 3.7-6 7.5-6s6.8 2.2 7.5 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M17 4.5 19.5 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        </div>
        <div class="stat-copy">
            <span>Mahasiswa putri</span>
            <strong>{{ number_format($stats['putri'], 0, ',', '.') }}</strong>
        </div>
        <span class="stat-note">Jenis kelamin P</span>
    </article>
</section>

<section class="toolbar-panel">
    <form method="GET" action="{{ route('biodata.index') }}" class="filter-form">
        <div class="search-field">
            <span class="input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau nomor HP..." aria-label="Cari biodata">
        </div>
        <div class="select-field">
            <select name="program_studi" aria-label="Filter program studi">
                <option value="">Semua program studi</option>
                @foreach (\App\Models\Biodata::PROGRAM_STUDI as $kode => $label)
                    <option value="{{ $kode }}" @selected($programStudi === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="button button-secondary">Terapkan</button>
        @if ($search !== '' || $programStudi !== '')
            <a href="{{ route('biodata.index') }}" class="button button-ghost">Reset</a>
        @endif
    </form>
    <div class="result-meta">
        @if ($biodatas->total() > 0)
            <span>Menampilkan <strong>{{ $biodatas->firstItem() }}&ndash;{{ $biodatas->lastItem() }}</strong> dari <strong>{{ $biodatas->total() }}</strong> data</span>
        @else
            <span>Tidak ada data yang cocok</span>
        @endif
        @if ($search !== '')
            <span class="filter-chip">Pencarian: {{ $search }}</span>
        @endif
        @if ($programStudi !== '')
            <span class="filter-chip">{{ \App\Models\Biodata::PROGRAM_STUDI[$programStudi] ?? $programStudi }}</span>
        @endif
    </div>
</section>

@if ($biodatas->isEmpty())
    <section class="empty-state">
        <div class="empty-illustration" aria-hidden="true">
            <svg viewBox="0 0 120 120" fill="none">
                <rect x="22" y="18" width="76" height="84" rx="12" fill="#fff" stroke="#c9d5cf" stroke-width="2"/>
                <circle cx="60" cy="47" r="15" fill="#edf5ee" stroke="#9bb4a8" stroke-width="2"/>
                <path d="M38 84c3-12 11-18 22-18s19 6 22 18" fill="#edf5ee" stroke="#9bb4a8" stroke-width="2" stroke-linecap="round"/>
                <path d="M37 30h17M37 38h11" stroke="#b9cbc2" stroke-width="2" stroke-linecap="round"/>
                <circle cx="94" cy="91" r="15" fill="#d9f99d"/>
                <path d="M94 84v14M87 91h14" stroke="#214d3f" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
        <h2>{{ $search !== '' || $programStudi !== '' ? 'Biodata tidak ditemukan' : 'Belum ada biodata' }}</h2>
        <p>{{ $search !== '' || $programStudi !== '' ? 'Coba ubah kata kunci atau filter program studi yang dipilih.' : 'Mulai dengan menambahkan profil mahasiswa pertama ke portal.' }}</p>
        @if ($search !== '' || $programStudi !== '')
            <a href="{{ route('biodata.index') }}" class="button button-secondary">Hapus filter</a>
        @else
            <a href="{{ route('biodata.create') }}" class="button button-primary">Tambah Biodata</a>
        @endif
    </section>
@else
    <section class="biodata-grid" aria-label="Daftar biodata">
        @foreach ($biodatas as $biodata)
            <article class="biodata-card">
                <div class="card-media">
                    @if ($biodata->foto)
                        <img src="{{ asset('storage/'.$biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}" loading="lazy">
                    @else
                        <div class="photo-placeholder">
                            <span>{{ $biodata->inisial }}</span>
                            <small>Foto profil</small>
                        </div>
                    @endif
                    <span class="prodi-badge">{{ $biodata->program_studi }}</span>
                    <span class="gender-badge {{ $biodata->jenis_kelamin === 'L' ? 'gender-male' : 'gender-female' }}">
                        {{ $biodata->jenis_kelamin }}
                    </span>
                </div>

                <div class="card-body">
                    <p class="card-nim">NIM {{ $biodata->nim }}</p>
                    <h2><a href="{{ route('biodata.show', $biodata) }}">{{ $biodata->nama_lengkap }}</a></h2>
                    <p class="card-prodi">{{ $biodata->program_studi_label }}</p>

                    <ul class="meta-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h2.2l1.2 4-1.6 1.2a12.3 12.3 0 0 0 6 6l1.2-1.6 4 1.2V17a2 2 0 0 1-2 2C10.6 19 5 13.4 5 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                            <span>{{ $biodata->no_hp }}</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5.5" width="16" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M4.5 7 12 12l7.5-5M8 15h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>{{ $biodata->tanggal_lahir->translatedFormat('d F Y') }}</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s6.5-5.2 6.5-11a6.5 6.5 0 1 0-13 0c0 5.8 6.5 11 6.5 11Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
                            <span class="line-clamp-1">{{ $biodata->alamat }}</span>
                        </li>
                    </ul>
                </div>

                <div class="card-actions">
                    <a href="{{ route('biodata.show', $biodata) }}" class="text-link">
                        Lihat detail
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M14 7l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="action-group">
                        <a href="{{ route('biodata.edit', $biodata) }}" class="icon-button icon-button-soft" aria-label="Edit biodata {{ $biodata->nama_lengkap }}" title="Edit">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 16.5V20h3.5L19 8.5 15.5 5 4 16.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m13.5 7 3.5 3.5" stroke="currentColor" stroke-width="1.7"/></svg>
                        </a>
                        <button type="button" class="icon-button icon-button-danger" aria-label="Hapus biodata {{ $biodata->nama_lengkap }}" title="Hapus"
                            data-delete-url="{{ route('biodata.destroy', $biodata) }}"
                            data-delete-name="{{ $biodata->nama_lengkap }}">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M9 7V4.8c0-.4.4-.8.8-.8h4.4c.4 0 .8.4.8.8V7M6.5 7l.8 11.4c.1.9.8 1.6 1.7 1.6h6c.9 0 1.6-.7 1.7-1.6L17.5 7M10 11v5M14 11v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    @if ($biodatas->hasPages())
        <div class="pagination-wrap">
            {{ $biodatas->links('vendor.pagination.custom') }}
        </div>
    @endif
@endif
@endsection
