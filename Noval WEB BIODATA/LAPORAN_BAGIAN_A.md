# LAPORAN BAGIAN A — ANALISIS KONSEP & TROUBLESHOOTING

**Nama:** ______________________________
**NIM:** ______________________________
**Kelas:** ______________________________
**Mata Kuliah:** Pemrograman Web / Framework Laravel
**Tanggal:** 5 Desember 2026

> Dokumen ini adalah acuan jawaban. Sesuai instruksi ujian, jawaban Bagian A perlu ditulis tangan pada lembar jawaban, lalu dipindai menjadi PDF.

---

## Soal 1 — Request Lifecycle, Routing, dan Blade

Ketika mahasiswa membuka URL `/biodata/create`, Laravel memproses permintaan melalui beberapa tahap berikut.

### 1. Request diterima web server dan masuk ke front controller

Browser mengirim request HTTP:

```http
GET /biodata/create HTTP/1.1
Host: portal-biodata.test
```

Web server Laragon (Apache/Nginx) atau `php artisan serve` mengarahkan seluruh request ke file `public/index.php`. File ini adalah pintu masuk tunggal (front controller) aplikasi Laravel.

### 2. Bootstrap aplikasi

`public/index.php` memuat autoloader Composer, membuat instance aplikasi dari `bootstrap/app.php`, lalu menjalankan HTTP Kernel. Pada tahap ini Laravel memuat konfigurasi, environment `.env`, service provider, serta exception handler.

### 3. Global middleware dijalankan

HTTP Kernel menjalankan global middleware, antara lain:

- `TrustProxies`
- `HandleCors`
- `PreventRequestsDuringMaintenance`
- `ValidatePostSize`
- `TrimStrings`
- `ConvertEmptyStringsToNull`

Setelah itu request diteruskan ke router.

### 4. Router mencocokkan URL dan method

`routes/web.php` memiliki definisi:

```php
Route::middleware('auth')->group(function () {
    Route::resource('biodata', BiodataController::class);
});
```

Route `GET /biodata/create` dicocokkan dengan aksi:

```text
BiodataController@create
```

Route juga menempelkan middleware `auth`. Middleware ini memeriksa apakah pengguna sudah login. Jika belum, pengguna diarahkan ke `/login`. Jika sudah, request dilanjutkan.

### 5. Middleware grup `web` dijalankan

Sebelum controller dieksekusi, middleware grup `web` berjalan:

- `EncryptCookies`
- `StartSession`
- `ShareErrorsFromSession`
- `VerifyCsrfToken`
- `SubstituteBindings`

Middleware ini menyiapkan session, cookie, validasi CSRF, serta binding model (jika ada).

### 6. Controller dijalankan

`BiodataController@create` menerima request dan menyiapkan data yang dibutuhkan view:

```php
public function create(): View
{
    return view('biodata.create', [
        'biodata' => new Biodata(),
        'programStudiOptions' => Biodata::PROGRAM_STUDI,
        'jenisKelaminOptions' => Biodata::JENIS_KELAMIN,
    ]);
}
```

Controller tidak langsung menulis HTML. Tugasnya adalah mengatur alur aplikasi dan menyerahkan data ke view.

### 7. Blade template dikompilasi dan dirender

Laravel merender `resources/views/biodata/create.blade.php`. File ini menggunakan layout `layouts.app` dan partial `biodata.partials.form`. Blade menerjemahkan directive seperti:

- `@csrf` menjadi input hidden token CSRF.
- `{{ old('nim') }}` menjadi nilai isian sebelumnya yang sudah di-escape.
- `@error('nim')` menjadi blok pesan error validasi.
- `@foreach` menjadi perulangan opsi program studi.

Jika belum ada versi cache, Blade mengompilasi template menjadi file PHP di `storage/framework/views`. Hasil akhirnya adalah HTML.

### 8. Response dikirim ke browser

Laravel mengirim response HTML beserta cookie session. Browser memuat CSS dan JavaScript, lalu menampilkan form biodata. File CSS berada di `public/css/app.css` dan JavaScript di `public/js/app.js`.

### Peran Route, Controller, dan Blade

| Komponen | Peran |
|---|---|
| **Route** | Memetakan URL dan method HTTP ke aksi controller, serta menentukan middleware yang harus dilewati. |
| **Controller** | Menerima request, menjalankan logika aplikasi, memvalidasi/menyiapkan data, lalu memilih view yang akan dikembalikan. |
| **Blade Template** | Menyusun tampilan HTML, menampilkan data secara aman dengan escaping, mempertahankan input lama, dan menampilkan pesan validasi. |

---

## Soal 2 — Keamanan Form Login dan Hashing Password

### 1. Penyebab Error 419 PAGE EXPIRED

Error **419 PAGE EXPIRED** terjadi karena token **CSRF (Cross-Site Request Forgery)** tidak ada, tidak cocok, atau sudah kedaluwarsa saat form dikirim.

Laravel mengaktifkan middleware `VerifyCsrfToken` pada grup middleware `web`. Middleware ini membandingkan token yang dikirim melalui form dengan token yang tersimpan di session pengguna. Jika tidak cocok, Laravel menolak request dengan status 419.

Penyebab umum:

1. Form tidak memiliki directive `@csrf`.
2. Session pengguna sudah kedaluwarsa atau cookie session terhapus.
3. Form dibuka dari cache browser dalam waktu lama sehingga token lama masih digunakan.
4. Request dikirim tanpa membawa cookie session.
5. Aplikasi diakses melalui domain/port yang berbeda sehingga cookie tidak ikut terkirim.

### 2. Directive Blade untuk Mengatasi

Tambahkan directive `@csrf` di dalam elemen `<form>`:

```blade
<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <input type="text" name="login" value="{{ old('login') }}">
    <input type="password" name="password">

    <button type="submit">Masuk</button>
</form>
```

`@csrf` menghasilkan input hidden:

```html
<input type="hidden" name="_token" value="TOKEN_SESSION">
```

Untuk form update/delete, tambahkan juga `@method('PUT')` atau `@method('DELETE')`.

### 3. Larangan Menyimpan Password dalam Plain Text

Password tidak boleh disimpan sebagai teks asli karena:

1. Jika database bocor, penyerang langsung mengetahui password asli pengguna.
2. Banyak pengguna memakai password yang sama untuk email, media sosial, dan layanan lain. Kebocoran satu aplikasi dapat menyebabkan **credential stuffing** di layanan lain.
3. Admin atau pihak internal yang memiliki akses database dapat melihat password pengguna.
4. Log, backup, dan proses debugging dapat ikut membocorkan password.
5. Praktik ini melanggar prinsip keamanan data dan standar perlindungan kredensial.

Password harus disimpan sebagai **hash satu arah** yang dilengkapi salt dan biaya komputasi. Laravel menyediakan:

- Facade **`Hash`**
  - `Hash::make($password)` untuk membuat hash.
  - `Hash::check($password, $hash)` untuk memverifikasi password.
- Helper **`bcrypt()`**.
- Facade **`Auth`** dengan `Auth::attempt()` yang otomatis memverifikasi hash.
- Cast model **`'password' => 'hashed'`** agar password otomatis di-hash saat disimpan.

Contoh:

```php
use Illuminate\Support\Facades\Hash;

$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),
]);

if (Hash::check($request->password, $user->password)) {
    // Password benar
}
```

Pada aplikasi ini, password di-hash dengan `Hash::make('password')` di seeder dan model `User` memakai cast `'password' => 'hashed'`. Autentikasi menggunakan `Auth::attempt()`.

---

## Soal 3 — Identifikasi dan Perbaikan Kode Controller

Kode awal:

```php
public function store(Request $request)
{
    $request->validate([
        'nim' => 'required|unique:biodatas,nim',
        'nama_lengkap' => 'required|max:100',
        'email' => 'required|email',
        'no_hp' => 'required|numeric',
    ]);

    Biodata::create($request->all());

    return redirect('/biodata')->with('success', 'Data berhasil disimpan');
}
```

### Masalah 1 — Mass Assignment dan `$request->all()`

`Biodata::create($request->all())` mengirim **seluruh** input request ke model. Ini berbahaya karena:

- Jika `$fillable` belum diatur, Laravel melempar `MassAssignmentException`.
- Jika `$fillable` terlalu terbuka, penyerang dapat mengirim field tambahan seperti `user_id`, `id`, atau field sensitif lain.
- Data yang belum divalidasi tetap ikut masuk.
- Field internal seperti `_token`, `_method`, dan file upload dapat ikut dikirim ke proses create/update.

**Perbaikan:** gunakan hasil validasi, bukan `$request->all()`, dan batasi atribut pada model.

```php
protected $fillable = [
    'user_id',
    'nim',
    'nama_lengkap',
    'program_studi',
    'jenis_kelamin',
    'tanggal_lahir',
    'no_hp',
    'alamat',
    'foto',
];
```

```php
$validated = $request->validate([
    'nim' => ['required', 'string', 'max:20', 'unique:biodatas,nim'],
    'nama_lengkap' => ['required', 'string', 'max:100'],
    // ...
]);

$validated['user_id'] = $request->user()->id;

Biodata::create($validated);
```

### Masalah 2 — NIM Unik Gagal Saat Update

Rule `unique:biodatas,nim` tanpa pengecualian akan menganggap NIM milik record yang sedang diedit sebagai duplikat. Akibatnya, pengguna tidak bisa menyimpan perubahan jika NIM tidak diubah.

**Perbaikan:** gunakan `Rule::unique()` dengan `ignore()` pada method update.

```php
use Illuminate\Validation\Rule;

'nim' => [
    'required',
    'string',
    'max:20',
    Rule::unique('biodatas', 'nim')->ignore($biodata->id),
],
```

### Masalah 3 — Validasi Tidak Lengkap dan Tidak Sesuai Struktur Tabel

Kode awal hanya memvalidasi sebagian field. Padahal tabel `biodatas` membutuhkan `program_studi`, `jenis_kelamin`, `tanggal_lahir`, dan `alamat` yang `NOT NULL`. Validasi `email` juga tidak relevan jika kolom email tidak ada di tabel `biodatas`. Field foto belum divalidasi.

**Perbaikan:** lengkapi aturan validasi sesuai struktur database.

```php
$validated = $request->validate([
    'nim' => ['required', 'string', 'max:20', Rule::unique('biodatas', 'nim')],
    'nama_lengkap' => ['required', 'string', 'max:100'],
    'program_studi' => ['required', Rule::in(array_keys(Biodata::PROGRAM_STUDI))],
    'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
    'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
    'no_hp' => ['required', 'string', 'regex:/^[0-9]+$/', 'digits_between:10,15'],
    'alamat' => ['required', 'string', 'max:1000'],
    'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
]);
```

### Masalah 4 — `user_id` Tidak Diisi dan Berpotensi Dimanipulasi

Tabel memiliki foreign key `user_id`, tetapi kode awal tidak mengisinya. Jika `user_id` diambil dari input, pengguna dapat memalsukan pemilik data.

**Perbaikan:** isi dari user yang sedang login.

```php
$validated['user_id'] = $request->user()->id;
```

Jangan masukkan `user_id` ke dalam field form yang dapat diedit pengguna.

### Masalah 5 — Tidak Ada Pengamanan Kepemilikan Data

Walaupun route sudah memakai middleware `auth`, kode belum memeriksa apakah pengguna berhak mengubah data tertentu. Untuk aplikasi dengan banyak peran, tambahkan policy/authorization agar pengguna hanya dapat mengubah datanya sendiri.

```php
$this->authorize('update', $biodata);
```

### Masalah 6 — Race Condition pada Keunikan NIM

Validasi `unique` dapat lolos jika dua request menyimpan NIM yang sama secara hampir bersamaan. Database tetap harus memiliki constraint `UNIQUE` pada kolom `nim`, dan error duplikasi perlu ditangani dengan pesan yang ramah.

**Perbaikan:** pertahankan `unique()` pada migration:

```php
$table->string('nim', 20)->unique();
```

Serta tangani `QueryException` bila diperlukan.

### Versi Perbaikan Method Store dan Update

```php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

public function store(Request $request)
{
    $validated = $this->validateBiodata($request);
    $validated['user_id'] = $request->user()->id;

    if ($request->hasFile('foto')) {
        $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
    }

    Biodata::create($validated);

    return redirect()
        ->route('biodata.index')
        ->with('success', 'Biodata berhasil disimpan.');
}

public function update(Request $request, Biodata $biodata)
{
    $validated = $this->validateBiodata($request, $biodata);
    $oldPhoto = $biodata->foto;

    if ($request->hasFile('foto')) {
        $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
    }

    $biodata->update($validated);

    if ($request->hasFile('foto') && $oldPhoto) {
        Storage::disk('public')->delete($oldPhoto);
    }

    return redirect()
        ->route('biodata.show', $biodata)
        ->with('success', 'Biodata berhasil diperbarui.');
}

private function validateBiodata(Request $request, ?Biodata $biodata = null): array
{
    return $request->validate([
        'nim' => [
            'required',
            'string',
            'max:20',
            Rule::unique('biodatas', 'nim')->ignore($biodata?->id),
        ],
        'nama_lengkap' => ['required', 'string', 'max:100'],
        'program_studi' => ['required', Rule::in(array_keys(Biodata::PROGRAM_STUDI))],
        'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
        'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
        'no_hp' => ['required', 'string', 'regex:/^[0-9]+$/', 'digits_between:10,15'],
        'alamat' => ['required', 'string', 'max:1000'],
        'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
    ]);
}
```

### Ringkasan Perbaikan

| No | Masalah | Perbaikan |
|---|---|---|
| 1 | Mass assignment melalui `$request->all()` | Gunakan `$request->validate()` dan `$fillable` |
| 2 | NIM dianggap duplikat saat update | `Rule::unique(...)->ignore($biodata->id)` |
| 3 | Validasi tidak lengkap/tidak sesuai tabel | Lengkapi aturan untuk semua kolom wajib dan foto |
| 4 | `user_id` tidak diisi / bisa dimanipulasi | Isi dari `$request->user()->id` |
| 5 | Tidak ada otorisasi kepemilikan | Tambahkan policy/authorize |
| 6 | Potensi race condition NIM | Constraint UNIQUE di database + penanganan error |
