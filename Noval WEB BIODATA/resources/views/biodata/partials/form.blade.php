@php
    $isEdit = $biodata->exists;
    $selectedGender = old('jenis_kelamin', $biodata->jenis_kelamin);
    $selectedProdi = old('program_studi', $biodata->program_studi);
@endphp

<div class="form-layout">
    <div class="form-main">
        <section class="panel form-panel">
            <div class="panel-heading">
                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <p class="eyebrow">Identitas akademik</p>
                        <h2>Data mahasiswa</h2>
                    </div>
                </div>
                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 4 3 8.5 12 13l9-4.5L12 4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M6.5 10.5v4.2c0 1.4 2.5 3.3 5.5 3.3s5.5-1.9 5.5-3.3v-4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="nim">NIM <span class="required">*</span></label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $biodata->nim) }}" maxlength="20" placeholder="Contoh: 22010001" autocomplete="off" class="@error('nim') is-invalid @enderror">
                    @error('nim')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="nama_lengkap">Nama lengkap <span class="required">*</span></label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $biodata->nama_lengkap) }}" maxlength="100" placeholder="Nama sesuai data akademik" autocomplete="name" class="@error('nama_lengkap') is-invalid @enderror">
                    @error('nama_lengkap')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="program_studi">Program studi <span class="required">*</span></label>
                    <div class="select-shell">
                        <select name="program_studi" id="program_studi" class="@error('program_studi') is-invalid @enderror">
                            <option value="" disabled @selected($selectedProdi === '')>Pilih program studi</option>
                            @foreach ($programStudiOptions as $kode => $label)
                                <option value="{{ $kode }}" @selected($selectedProdi === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('program_studi')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="tanggal_lahir">Tanggal lahir <span class="required">*</span></label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', optional($biodata->tanggal_lahir)->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="@error('tanggal_lahir') is-invalid @enderror">
                    @error('tanggal_lahir')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field field-span-2">
                    <span class="field-label">Jenis kelamin <span class="required">*</span></span>
                    <div class="radio-grid" role="radiogroup" aria-label="Jenis kelamin">
                        <label class="radio-card {{ $selectedGender === 'L' ? 'is-selected' : '' }}">
                            <input type="radio" name="jenis_kelamin" value="L" @checked($selectedGender === 'L')>
                            <span class="radio-indicator" aria-hidden="true"></span>
                            <span class="radio-copy">
                                <strong>Laki-laki</strong>
                                <small>Kode L</small>
                            </span>
                            <span class="radio-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><circle cx="10" cy="10" r="5" stroke="currentColor" stroke-width="1.7"/><path d="m14 14 5 5M15 19h4v-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </label>
                        <label class="radio-card {{ $selectedGender === 'P' ? 'is-selected' : '' }}">
                            <input type="radio" name="jenis_kelamin" value="P" @checked($selectedGender === 'P')>
                            <span class="radio-indicator" aria-hidden="true"></span>
                            <span class="radio-copy">
                                <strong>Perempuan</strong>
                                <small>Kode P</small>
                            </span>
                            <span class="radio-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="9" r="5" stroke="currentColor" stroke-width="1.7"/><path d="M12 14v6M9 18h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            </span>
                        </label>
                    </div>
                    @error('jenis_kelamin')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </section>

        <section class="panel form-panel">
            <div class="panel-heading">
                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <p class="eyebrow">Kontak &amp; domisili</p>
                        <h2>Informasi pribadi</h2>
                    </div>
                </div>
                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 21s6.5-5.2 6.5-11a6.5 6.5 0 1 0-13 0c0 5.8 6.5 11 6.5 11Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
                </span>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="no_hp">Nomor HP / WhatsApp <span class="required">*</span></label>
                    <input type="tel" name="no_hp" id="no_hp" value="{{ old('no_hp', $biodata->no_hp) }}" maxlength="15" inputmode="numeric" pattern="[0-9]*" placeholder="Contoh: 081234567890" autocomplete="tel" class="@error('no_hp') is-invalid @enderror">
                    <span class="field-hint">10&ndash;15 digit, hanya angka.</span>
                    @error('no_hp')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field field-span-2">
                    <label for="alamat">Alamat domisili <span class="required">*</span></label>
                    <textarea name="alamat" id="alamat" rows="4" maxlength="1000" placeholder="Tulis alamat lengkap: jalan, nomor, kelurahan, kota, provinsi" class="@error('alamat') is-invalid @enderror">{{ old('alamat', $biodata->alamat) }}</textarea>
                    <span class="field-hint">Maksimal 1.000 karakter.</span>
                    @error('alamat')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </section>
    </div>

    <aside class="form-aside">
        <section class="panel photo-panel">
            <div class="panel-heading compact">
                <div>
                    <p class="eyebrow">Foto profil</p>
                    <h2>Pas foto mahasiswa</h2>
                </div>
            </div>

            <div class="photo-preview-frame">
                <img data-photo-preview
                     src="{{ $biodata->foto ? asset('storage/'.$biodata->foto) : '' }}"
                     alt="Pratinjau foto profil"
                     @if (! $biodata->foto) hidden @endif>
                <span class="photo-fallback" data-photo-fallback @if ($biodata->foto) hidden @endif>{{ $biodata->inisial ?: 'M' }}</span>
                <span class="photo-frame-label">{{ $biodata->foto ? 'Foto saat ini' : 'Belum ada foto' }}</span>
            </div>

            <label class="upload-button" for="foto">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M5 15v3a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $biodata->foto ? 'Ganti foto' : 'Pilih foto' }}
            </label>
            <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="visually-hidden @error('foto') is-invalid @enderror" data-photo-input>
            <p class="upload-hint">Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.</p>
            @error('foto')<span class="field-error">{{ $message }}</span>@enderror
        </section>

        <section class="panel tip-panel">
            <div class="tip-heading">
                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M9 18h6M10 21h4M8.5 14.5A6 6 0 1 1 15.5 14.5c-.8.6-1.5 1.4-1.5 2.5h-4c0-1.1-.7-1.9-1.5-2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h2>Tips pengisian</h2>
            </div>
            <ul class="tip-list">
                <li>Pastikan NIM belum pernah digunakan pada biodata lain.</li>
                <li>Gunakan nomor HP aktif agar mudah dihubungi.</li>
                <li>Pas foto sebaiknya formal dengan rasio potret.</li>
                <li>Periksa kembali data sebelum menyimpan.</li>
            </ul>
            <div class="required-note"><span class="required">*</span> Wajib diisi</div>
        </section>
    </aside>
</div>

<div class="form-actions-bar">
    <a href="{{ $isEdit ? route('biodata.show', $biodata) : route('biodata.index') }}" class="button button-ghost">Batal</a>
    <button type="submit" class="button button-primary button-lg">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4h11l3 3v13H5V4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 4v5h7V4M8 20v-6h8v6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
        {{ $isEdit ? 'Simpan perubahan' : 'Simpan biodata' }}
    </button>
</div>
