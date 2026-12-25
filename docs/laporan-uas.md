# Draf Laporan Praktikum UAS Praktik Web
## Portal Resmi Institut Pertanian Nusantara (IPN) & Katalog Komoditas Kebun Percobaan

- **Nama:** Naili Aridah
- **NIM:** C050425015
- **Program Studi:** Sistem Informasi Kota Cerdas (Semester III)
- **Nomor Absen / Paket Project:** 8 — Institut Pertanian
- **Modul Khusus:** Katalog Komoditas Kebun Percobaan (`commodities`)

---

## 1. Latar Belakang & Tujuan
Portal Resmi Institut Pertanian Nusantara (IPN) dibangun menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js untuk menyajikan informasi akademik kampus (sambutan rektor, visi-misi, program studi, fasilitas, berita, dan pengumuman) serta **Katalog Komoditas Kebun Percobaan** yang dapat dicari dan difilter oleh pengunjung publik maupun dikelola melalui panel admin berbasis peran (`admin` dan `editor`).

## 2. Alur Pengerjaan (Tahap 1–7)
1. **Tahap 1 (PRD & Aturan Agen):** Penyusunan `docs/PRD.md`, `AGENTS.md`, dan `docs/prompt-desain.md` sesuai ketentuan Project No. 8.
2. **Tahap 2 (Desain di Google Stitch):** Pembuatan proyek Stitch *Portal Institut Pertanian Nusantara (IPN)*, penyusunan `design/DESIGN.md`, dan ekspor layar HTML ke `design/`.
3. **Tahap 3 (Setup OpenCode v2 & Laravel 13):** Instalasi `@opencode/cli@2.6.7`, konfigurasi PHP `8.3.38`, `composer.json` (`platform.php: 8.3.38`), dan inisialisasi Git.
4. **Tahap 4 (Frontend Publik):** Pembangunan layout Blade responsif (360 px mobile & 1366 px desktop), Tailwind CSS + Alpine.js via Vite.
5. **Tahap 5 (Backend MySQL, RBAC & CRUD):** Migration, model Eloquent, seeder, autentikasi dengan rate limiting, middleware `EnsureUserHasRole` (`admin` vs `editor` 403), CRUD seluruh modul, upload gambar berbasis disk `Storage`, serta 8 feature test.
6. **Tahap 6 (Supabase PostgreSQL & Storage):** Konfigurasi koneksi PostgreSQL Session pooler (Data API nonaktif) dan `league/flysystem-aws-s3-v3` untuk bucket publik Supabase Storage.
7. **Tahap 7 (Deployment Vercel):** Penyiapan `Dockerfile.vercel` (FrankenPHP PHP 8.4 + `pdo_pgsql`), `Caddyfile`, `vercel.json`, `.dockerignore`, dan `trustProxies(at: '*')`.

## 3. Struktur Basis Data
Selain tabel `users` (dengan kolom `role`: `admin` | `editor`), terdapat 5 tabel utama:
- `study_programs` (slug unik, jenjang, akreditasi)
- `facilities` (slug unik, kategori, lokasi)
- `news` (slug unik, relasi `user_id`, tanggal terbit)
- `announcements` (slug unik, relasi `user_id`, tanggal terbit)
- `commodities` *(Modul Khusus)* (slug unik, nama lokal, nama ilmiah, kategori, lokasi petak, musim panen, status budidaya, status unggulan)

## 4. Hasil Pengujian
- Seluruh 8 feature test pada `php artisan test` lulus (54 assertions), mencakup:
  1. Akses halaman publik (`/`) dan modul khusus (`/komoditas`, `/komoditas/{slug}`).
  2. Redirect tamu ke `/login` dan autentikasi admin/editor.
  3. Penolakan HTTP `403` bagi role `editor` pada `/admin/users`, `/admin/study-programs`, dan `/admin/facilities`.
  4. CRUD `admin` pada manajemen pengguna dan program studi.
  5. CRUD modul khusus `commodities`, validasi server-side, slug unik otomatis, dan unggah gambar ke disk `Storage`.

## 5. Refleksi & Catatan Error
Seluruh kendala nyata yang ditemui beserta solusinya terdokumentasi di [docs/catatan-error.md](catatan-error.md) (antara lain penyesuaian PHP 8.2 ke 8.3.38, kebijakan skrip PowerShell & npm `allowScripts` untuk OpenCode v2, serta sinkronisasi controller publik setelah integrasi backend).

## 6. Lampiran Bukti (Diisi Saat Pengumpulan)
- Tautan Repositori GitHub: *(isi setelah push)*
- URL Aplikasi Online (Vercel): *(isi setelah deploy)*
- Video Simulasi YouTube (5–8 menit): *(isi setelah unggah)*
- Tangkapan layar Stitch, Supabase (Table Editor & Data API nonaktif), Desktop 1366 px, Mobile 360 px, dan `php artisan test`.
