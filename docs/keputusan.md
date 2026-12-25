# Catatan Keputusan Teknis — Portal Institut Pertanian Nusantara (IPN)

Dokumen ini mencatat keputusan teknis yang diambil selama pengerjaan praktikum agar selaras dengan `docs/PRD.md` dan modul praktikum.

1. **Identitas Institusi & Modul Khusus:**
   - Nomor Absen 8 → **Institut Pertanian Nusantara (IPN)** dengan modul khusus **Katalog Komoditas Kebun Percobaan (`commodities`)**.
   - Semua fitur mengacu pada `docs/PRD.md` (fitur publik, panel admin dengan RBAC `admin` dan `editor`, 5 tabel utama selain `users`).

2. **Versi PHP & Composer Platform:**
   - PHP default pada `PATH` (`C:\xampp82\php\php.exe`) adalah **8.2.12**, sedangkan Laravel 13 mensyaratkan PHP 8.3+.
   - Dipilih **PHP 8.3.38** yang sudah terpasang di `%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe` (karena `herd-lite` tidak terpasang).
   - `composer.json` diatur menggunakan `config.platform.php` = `8.3.38`.

3. **Desain UI & Palet Warna (`design/DESIGN.md`):**
   - Tema pertanian modern: Hijau Zamrud/Hutan (`#14532D` / `#166534`), Emas Panen (`#D97706`), Sage (`#ECFDF5`), dan latar hangat (`#FAFAF9`).
   - Layar utama yang disiapkan di `design/`: `beranda.html`, `komoditas.html`, `komoditas-detail.html`, dan `admin-komoditas.html`.
   - Proyek Google Stitch sudah dibuat dengan ID `projects/9037912681262010692` (`Portal Institut Pertanian Nusantara (IPN)`).

4. **Frontend & Backend Stack:**
   - Laravel 13, Blade, Tailwind CSS v4 + Alpine.js melalui Vite (tanpa CDN pada aplikasi Laravel).
   - Database lokal MySQL (`portal_ipn`) dan siap dimigrasikan ke PostgreSQL Supabase (Eloquent ORM tanpa raw query khusus MySQL).
   - Penyimpanan gambar menggunakan `Storage::disk(...)` berbasis konfigurasi `FILESYSTEM_DISK` (`public` untuk lokal, `s3` untuk Supabase Storage).
