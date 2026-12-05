@extends('layouts.app')

@section('title', 'Tambah Biodata')

@section('content')
<div class="page-topbar">
    <a href="{{ route('biodata.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5M10 7l-5 5 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Kembali ke daftar
    </a>
</div>

<section class="page-heading form-page-heading">
    <div class="page-heading-copy">
        <p class="eyebrow">Biodata baru</p>
        <h1>Tambah Biodata Mahasiswa</h1>
        <p>Lengkapi identitas akademik dan informasi kontak mahasiswa. Kolom bertanda <span class="required">*</span> wajib diisi.</p>
    </div>
    <span class="step-pill">Langkah 1 dari 1</span>
</section>

<form method="POST" action="{{ route('biodata.store') }}" enctype="multipart/form-data" class="biodata-form">
    @csrf
    @include('biodata.partials.form')
</form>
@endsection
