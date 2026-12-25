# Catatan Error & Solusi (Bahan Refleksi Praktikum)

Daftar kendala nyata yang terjadi selama pengerjaan proyek dari Tahap 1 hingga selesai:

1. **Tahap 1 — PHP Default Masih 8.2.12 (XAMPP)**
   - **Gejala:** `composer create-project laravel/laravel` otomatis memasang Laravel 12 karena `php -v` di PATH masih `8.2.12` (Laravel 13 butuh PHP 8.3+).
   - **Penyebab:** PHP 8.2.12 dari XAMPP berada lebih awal di variabel `PATH` Windows, dan `%USERPROFILE%\.config\herd-lite\bin\php.exe` tidak tersedia.
   - **Solusi:** Memasang dan memakai **PHP 8.3.38** dari WinGet serta mengaktifkan ekstensi wajib di `php.ini` (`pdo_mysql`, `pdo_pgsql`, `pdo_sqlite`, `gd`, `curl`, `mbstring`, `openssl`, `zip`, `fileinfo`), lalu mengatur `platform.php` ke `8.3.38`.

2. **Tahap 1 — Skrip PowerShell (`npm.ps1` / `opencode.ps1`) Diblokir ExecutionPolicy**
   - **Gejala:** Menjalankan `npm -v` atau `opencode --version` di PowerShell memunculkan error `PSSecurityException: running scripts is disabled on this system`.
   - **Penyebab:** Kebijakan eksekusi skrip PowerShell di Windows membatasi file `.ps1`.
   - **Solusi:** Memanggil biner `.cmd` secara langsung (`npm.cmd`, `opencode.cmd`).

3. **Tahap 1 & 2 — Error `EPERM: operation not permitted, mkdir` di Sandbox**
   - **Gejala:** Perintah `npm install -g` dan `opencode.cmd --version` gagal membuat direktori di `AppData` saat dijalankan di dalam sandbox.
   - **Penyebab:** Pembatasan tulis ke direktori profil pengguna di luar workspace.
   - **Solusi:** Menjalankan perintah instalasi global npm di luar sandbox (`BypassSandbox`).

4. **Tahap 2 — Koneksi Agent ke Google Stitch MCP (`conversation_send_message` / `file_save`)**
   - **Gejala:** `project_create` dan `project_list` berhasil, namun pemanggilan `conversation_send_message` / `file_save` via MCP mengembalikan `Request contains an invalid argument` / `fetch failed`, dan `stitch.cmd status --json` melaporkan `canvas.present: false` di CLI.
   - **Penyebab:** API key tersimpan di credential plugin IDE sehingga CLI lokal belum membaca `STITCH_API_KEY`, dan skema argumen MCP Canvas V2 berbeda untuk pesan langsung.
   - **Solusi:** Proyek Stitch tetap dibuat melalui akun resmi, lalu spesifikasi desain (`DESIGN.md`) dan 4 halaman HTML referensi (`beranda.html`, `komoditas.html`, `komoditas-detail.html`, `admin-komoditas.html`) diekspor/disimpan ke folder `design/`.

5. **Tahap 3 — `@opencode/cli` Tidak Membuat Shim `opencode.cmd` Saat Instalasi Pertama**
   - **Gejala:** Setelah `npm install -g @opencode/cli`, perintah `opencode.cmd --version` tidak ditemukan karena skrip `postinstall.mjs` diblokir oleh pengaturan `allowScripts` npm.
   - **Penyebab:** Kebijakan npm memblokir `install-scripts` paket baru secara default.
   - **Solusi:** Menjalankan `npm.cmd install -g --allow-scripts=@opencode/cli @opencode/cli` sehingga binary terpasang dan `opencode.cmd --version` menghasilkan `opencode v2.6.7`.

6. **Tahap 4 & 5 — `PublicPortalController` Tertimpa Data Contoh Statis & Pencarian Portabel**
   - **Gejala:** Setelah Tahap 4 dijalankan di OpenCode, test `test_commodity_crud_validates_input_generates_unique_slug_and_renders_publicly` gagal (`404` pada `/komoditas/{slug}`) karena `PublicPortalController` masih memakai koleksi data statis, belum terhubung ke database. Selain itu `DatabaseSeeder` belum membaca `ADMIN_EMAIL`/`ADMIN_PASSWORD` dari `.env` dan `AuthController` belum memiliki rate limiter.
   - **Penyebab:** Tahap 4 sengaja menggunakan data contoh sementara, namun integrasi Tahap 5a–5c belum diterapkan ulang ke controller publik.
   - **Solusi:** Mengembalikan `PublicPortalController` ke query Eloquent dengan `whereLike` (portabel MySQL & PostgreSQL), menambahkan `RateLimiter` di `AuthController`, membaca `ADMIN_EMAIL`/`ADMIN_PASSWORD` di `DatabaseSeeder`, serta menambah test unggah gambar (`Storage::fake('public')`). Seluruh 8 feature test lulus.

7. **Tahap 6 — `cURL error 60: SSL certificate problem` saat Uji Supabase Storage S3 di Windows**
   - **Gejala:** Saat menguji unggah ke Supabase Storage (`Storage::disk('s3')->put(...)`) dari PHP 8.3.38 lokal di Windows, muncul `cURL error 60: SSL certificate problem: unable to get local issuer certificate`.
   - **Penyebab:** Instalasi PHP 8.3 baru dari WinGet belum memiliki path `curl.cainfo` dan `openssl.cafile` pada `php.ini`.
   - **Solusi:** Mengarahkan `curl.cainfo` dan `openssl.cafile` di `php.ini` PHP 8.3 ke `C:\xampp82\apache\bin\curl-ca-bundle.crt`, lalu menguji ulang hingga `S3_PUT=YES` dan `S3_EXISTS=YES`.



