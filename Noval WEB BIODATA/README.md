# Portal Biodata Mahasiswa — UTS Pemrograman Web Laravel

Aplikasi modul **Autentikasi** dan **Manajemen Biodata Mahasiswa Diploma III** menggunakan **Laravel 10**, **MySQL**, dan PHP 8.1. Tampilan dibuat responsif tanpa ketergantungan build tool, sehingga dapat langsung dijalankan melalui Laragon.

## Fitur

### Autentikasi
- `GET /login` untuk form login dan `POST /login` untuk memproses autentikasi.
- Login menggunakan **email atau NIM** melalui `Auth::attempt()`.
- Proteksi `@csrf` pada form dan rate limiting percobaan login.
- Regenerasi session setelah login (`$request->session()->regenerate()`).
- Pesan kegagalan login yang informatif dan input email/NIM tetap tersimpan dengan `old()`.
- Logout `POST /logout` dengan `invalidate()` dan `regenerateToken()`.
- Password disimpan menggunakan hashing (`Hash::make()` / cast `hashed`), bukan plain text.

### Biodata
- Migration tabel `biodatas` lengkap dengan foreign key `user_id` ke tabel `users`.
- Middleware `auth` melindungi seluruh route `/biodata`.
- CRUD lengkap: daftar, tambah, detail, edit, hapus.
- Form lengkap: NIM, nama, program studi (select), jenis kelamin (radio), tanggal lahir, nomor HP, alamat, dan foto.
- Validasi server-side seluruh field, NIM unik, nomor HP hanya angka 10–15 digit, dan foto JPG/JPEG/PNG maksimal 2 MB.
- Pesan error ditampilkan di bawah masing-masing input dan isian lama dipertahankan dengan `old()`.
- Foto disimpan ke disk `public` melalui `store('foto-biodata', 'public')`.
- Foto lama otomatis dihapus saat diganti atau saat biodata dihapus.
- Dialog konfirmasi sebelum menghapus data.
- Pencarian nama/NIM/nomor HP, filter program studi, statistik, dan pagination.

## Akun Demo

| Nama | Email | NIM | Password |
|---|---|---|---|
| Nopal Aditya | `nopal@example.com` | `22010001` | `password` |
| Siti Rahmawati | `siti@example.com` | `22010002` | `password` |
| Budi Santoso | `budi@example.com` | `22010003` | `password` |

Login dapat menggunakan email **atau** NIM.

## Kebutuhan Sistem

- PHP >= 8.1 dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`, `gd`/`zip` sesuai bawaan Laragon.
- Composer 2.
- MySQL 8 / MariaDB melalui Laragon.

## Instalasi di Laragon

1. Letakkan folder project di `C:\laragon\www\Nopal_UTS`.
2. Buka terminal pada folder project, lalu jalankan:

```bash
composer install
```

3. Salin konfigurasi environment jika `.env` belum tersedia:

```bash
copy .env.example .env
php artisan key:generate
```

4. Buat database MySQL:

```sql
CREATE DATABASE nopal_uts CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atur bagian berikut pada `.env`:

```env
APP_NAME="Portal Biodata Mahasiswa"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nopal_uts
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migration dan seeder:

```bash
php artisan migrate:fresh --seed
```

6. Buat symbolic link storage:

```bash
php artisan storage:link
```

7. Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`. Jika port 8000 sedang dipakai, gunakan `php artisan serve --port=8010`. Laragon juga dapat mengakses project melalui virtual host, misalnya `http://nopal_uts.test`.

### Alternatif: Import Database SQL

File ekspor database tersedia di `database/nopal_uts.sql`.

Command Prompt / Git Bash:

```bash
mysql -u root < database/nopal_uts.sql
```

PowerShell:

```powershell
cmd /c "mysql -u root < database\nopal_uts.sql"
```

Setelah import, tetap jalankan:

```bash
php artisan storage:link
```

## Alur Penggunaan

1. Buka `/login`.
2. Masuk menggunakan akun demo, misalnya `nopal@example.com` / `password`.
3. Halaman `/biodata` menampilkan daftar kartu biodata.
4. Gunakan tombol **Tambah Biodata** untuk membuat data baru.
5. Gunakan **Lihat detail**, **Edit**, atau **Hapus** pada setiap kartu.
6. Tombol keluar tersedia pada header kanan atas.

## Pengujian

Perintah berikut menjalankan pengujian route dan proteksi autentikasi tanpa mengubah data demo:

```bash
php artisan test
```

Hasil yang diharapkan: seluruh test lulus (4 test, 15 assertion).

Pengujian manual yang sudah dilakukan:

- Login berhasil menggunakan email dan NIM.
- Password salah menampilkan pesan error dan mempertahankan input.
- Guest yang membuka `/biodata` diarahkan ke `/login`.
- Validasi NIM duplikat, nomor HP bukan angka, dan field wajib berjalan.
- Tambah, tampilkan, edit, dan hapus biodata berhasil.
- Upload foto tersimpan, dapat diakses dari browser, dan foto lama terhapus saat diganti.
- Foto ikut terhapus saat biodata dihapus.
- Logout menghapus session dan mengembalikan pengguna ke halaman login.

## Struktur Penting

```text
app/
├── Http/Controllers/
│   ├── AuthController.php
│   └── BiodataController.php
├── Models/
│   ├── Biodata.php
│   └── User.php
database/
├── migrations/2026_12_05_000001_create_biodatas_table.php
├── seeders/DatabaseSeeder.php
└── nopal_uts.sql
lang/id/validation.php
public/
├── css/app.css
├── favicon.svg
└── js/app.js
resources/views/
├── auth/login.blade.php
├── biodata/{index,create,show,edit}.blade.php
├── biodata/partials/form.blade.php
├── layouts/{app,guest}.blade.php
└── vendor/pagination/custom.blade.php
routes/web.php
tests/Feature/AuthenticationTest.php
```

## Catatan Keamanan

- Semua input ditulis ke database melalui array hasil validasi, bukan `$request->all()`.
- `$fillable` pada model membatasi atribut yang boleh diisi massal.
- `user_id` diisi dari `$request->user()->id`, tidak dapat dimanipulasi dari form.
- NIM divalidasi unik dan pada proses update memakai `Rule::unique(...)->ignore($biodata->id)` agar NIM milik sendiri tidak dianggap duplikat.
- File upload dibatasi tipe dan ukurannya, lalu disimpan dengan nama acak oleh Laravel.
- Seluruh halaman biodata menggunakan middleware `auth`.
- Password tidak pernah disimpan dalam bentuk plain text.

## Pengumpulan

- Folder `vendor/`, `node_modules/`, cache framework, dan file ZIP tidak disertakan di dalam ZIP final.
- Source code, SQL, dokumentasi Bagian A, dan file pendukung ada di folder project.
- Bagian A tersedia pada `LAPORAN_BAGIAN_A.md` untuk dijadikan acuan saat menulis tangan dan scan PDF sesuai instruksi ujian.
- ZIP final menyertakan `.env` lokal agar mudah dijalankan. File tersebut tetap diabaikan Git saat diunggah ke GitHub.
- Untuk mengunggah ke GitHub:

```bash
git init
git add .
git commit -m "UTS Laravel - Portal Biodata Mahasiswa"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

`.env` sudah masuk `.gitignore`, jadi jangan paksakan menambahkannya ke repository. Gunakan `.env.example` sebagai panduan konfigurasi.

### Checklist Sebelum Mengumpulkan

- [ ] Jalankan `php artisan migrate:fresh --seed` dan `php artisan storage:link`.
- [ ] Pastikan `php artisan serve` dapat membuka halaman login.
- [ ] Uji login, tambah, edit, upload foto, hapus, dan logout.
- [ ] Impor `database/nopal_uts.sql` pada database kosong untuk memastikan file SQL valid.
- [ ] Tulis jawaban Bagian A di lembar jawaban, lalu pindai menjadi PDF.
- [ ] Masukkan project, SQL, laporan Bagian A, dan scan PDF ke dalam ZIP/RAR.
- [ ] Unggah source code ke GitHub tanpa `vendor` dan `.env`.
- [ ] Kumpulkan tautan GitHub dan file ZIP/RAR sesuai instruksi dosen.
