# AGENTS.md — Panduan Kerja Agen untuk Portal Institut Pertanian Nusantara (IPN)

## 1. Konteks Proyek
- **Institusi:** Institut Pertanian Nusantara (IPN) — Paket Project No. 8 (Institut Pertanian).
- **Modul Khusus:** Katalog Komoditas Kebun Percobaan (`commodities`).
- **Stack Wajib:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) / PostgreSQL (Supabase), Vercel.

## 2. Aturan Arsitektur & Kode
- Gunakan **Laravel Blade** + **Tailwind CSS** + **Alpine.js** (tanpa SPA React/Vue terpisah).
- Pisahkan akses admin menggunakan middleware role (`EnsureUserHasRole`) dengan 2 role resmi: `admin` dan `editor`.
- Pastikan `editor` hanya bisa mengakses dashboard, berita, pengumuman, dan katalog komoditas; akses ke `users`, `study-programs`, dan `facilities` harus mengembalikan HTTP `403`.
- Semua konten publik (`news`, `announcements`, `study_programs`, `facilities`, `commodities`) wajib memiliki `slug` unik dan paginasi pada halaman daftar.
- Semua form CRUD wajib memiliki validasi di sisi server.
- Jangan pernah mengunggah `.env`, kredensial database, atau API key ke repositori Git.

## 3. Panduan UI & Responsivitas
- Desain mengacu pada hasil ekspor di folder `design/` dan `docs/PRD.md`.
- Uji dan pastikan tata letak rapi pada viewport **360 px** (mobile) dan **1366 px** (desktop).
- Gunakan palet warna bertema pertanian modern (hijau hutan/zamrud, krem/hangat, aksen tanah/emas panen) dengan kontras teks yang jelas.

## 4. Pengujian Wajib
- Jalankan `php artisan test` setelah setiap perubahan penting.
- Minimal 5 feature test harus tersedia dan lulus:
  1. Halaman publik beranda & modul khusus `/komoditas` dapat diakses dan menampilkan data.
  2. Login admin & editor berfungsi, tamu diarahkan ke `/login`.
  3. Role `editor` ditolak (`403`) saat mengakses manajemen pengguna (`/admin/users`).
  4. Role `admin` dapat melakukan CRUD pada manajemen pengguna dan modul master.
  5. CRUD modul khusus `commodities` (buat, validasi, tampil di publik berdasarkan slug unik).
