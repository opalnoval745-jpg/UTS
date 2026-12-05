@extends('layouts.app')

@section('title', 'Edit Biodata '.$biodata->nama_lengkap)

@section('content')
<div class="page-topbar">
    <a href="{{ route('biodata.show', $biodata) }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5M10 7l-5 5 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Kembali ke detail
    </a>
</div>

<section class="page-heading form-page-heading">
    <div class="page-heading-copy">
        <p class="eyebrow">Perbarui data</p>
        <h1>Edit Biodata Mahasiswa</h1>
        <p>Perbarui data <strong>{{ $biodata->nama_lengkap }}</strong>. Biarkan foto kosong jika tidak ingin menggantinya.</p>
    </div>
    <span class="step-pill">NIM {{ $biodata->nim }}</span>
</section>

<form method="POST" action="{{ route('biodata.update', $biodata) }}" enctype="multipart/form-data" class="biodata-form">
    @csrf
    @method('PUT')
    @include('biodata.partials.form')
</form>
@endsection
