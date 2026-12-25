# Product Requirements Document (PRD)
## Portal Resmi Institut Pertanian Nusantara (IPN) & Katalog Komoditas Kebun Percobaan

- **Penyusun:** Naili Aridah (NIM: C050425015)
- **Nomor Absen / Paket Project:** 8 — Institut Pertanian
- **Mata Kuliah:** Praktik Web (Semester III — Sistem Informasi Kota Cerdas)
- **Stack Teknologi:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL & Supabase Storage (cloud), Vercel (deployment)

---

## 1. Ringkasan Produk
Portal Resmi **Institut Pertanian Nusantara (IPN)** adalah aplikasi web profil institusi perguruan tinggi berbasis pertanian yang menyajikan informasi akademik, fasilitas kampus, berita, pengumuman, serta **Modul Khusus: Katalog Komoditas Kebun Percobaan (`commodities`)**. Aplikasi ini memiliki sisi publik untuk calon mahasiswa, mitra, dan masyarakat umum, serta panel admin berbasis peran (*role-based access control*) untuk pengelolaan data.

---

## 2. Tujuan & Target Pengguna
1. **Pengunjung Publik (Mahasiswa, Calon Mahasiswa, Mitra Riset, Masyarakat):**
   - Mengenal profil Institut Pertanian Nusantara (sambutan rektor, visi-misi, program studi, fasilitas).
   - Membaca berita terbaru dan pengumuman resmi kampus.
   - Menjelajahi **Katalog Komoditas Kebun Percobaan** berdasarkan kategori maupun pencarian kata kunci.
2. **Editor:**
   - Mengelola konten publik harian: Berita, Pengumuman, dan Katalog Komoditas Kebun Percobaan.
   - Tidak memiliki akses ke manajemen pengguna (`403 Forbidden`).
3. **Admin:**
   - Mengelola seluruh modul konten (Berita, Pengumuman, Program Studi, Fasilitas, Katalog Komoditas) serta Manajemen Pengguna (`users`).

---

## 3. Fitur Publik
Semua halaman publik wajib responsif pada lebar **360 px (mobile)** dan **1366 px (desktop)**, menggunakan navigasi yang jelas, serta memiliki footer institusi.

1. **Beranda (`/`)**
   - **Hero Section:** Judul institusi, tagline pertanian modern & berkelanjutan, CTA menuju Katalog Komoditas dan Program Studi.
   - **Sambutan Rektor:** Foto/profil singkat, pesan sambutan, dan nilai utama IPN.
   - **Visi & Misi:** Visi institusi dan daftar misi strategis.
   - **Ringkasan Program Studi:** Daftar program studi unggulan (link ke halaman `/program-studi`).
   - **Ringkasan Fasilitas:** Fasilitas utama termasuk kebun percobaan & laboratorium (link ke `/fasilitas`).
   - **Katalog Komoditas Unggulan:** Cuplikan komoditas kebun percobaan (link ke `/komoditas`).
   - **Berita & Pengumuman Terbaru:** Berita dan pengumuman terkini dengan link ke halaman masing-masing.
   - **Footer:** Alamat kampus, kontak, tautan cepat, dan hak cipta.
2. **Program Studi (`/program-studi` & `/program-studi/{slug}`)**
   - Daftar prodi dengan paginasi, jenjang (D3/S1/S2), akreditasi, dan halaman detail.
3. **Fasilitas (`/fasilitas`)**
   - Daftar fasilitas kampus (laboratorium, kebun percobaan, greenhouse, perpustakaan) dengan kategori dan lokasi.
4. **Berita (`/berita` & `/berita/{slug}`)**
   - Daftar berita dengan paginasi, pencarian judul, slug unik, dan halaman detail artikel.
5. **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**
   - Daftar pengumuman dengan paginasi, tanggal terbit, slug unik, dan halaman detail.
6. **Modul Khusus — Katalog Komoditas Kebun Percobaan (`/komoditas` & `/komoditas/{slug}`)**
   - Menampilkan katalog komoditas hasil riset dan budidaya kebun percobaan IPN.
   - Filter berdasarkan **kategori** (mis. Pangan, Hortikultura, Perkebunan, Tanaman Obat) dan **pencarian nama / nama ilmiah**.
   - Paginasi rapi dan halaman detail komoditas (nama lokal, nama ilmiah, kategori, lokasi petak kebun, musim/siklus panen, status budidaya, deskripsi, foto).

---

## 4. Fitur Admin & Hak Akses (RBAC)
Autentikasi menggunakan email dan password (`users`).

| Modul / Fitur | Role `admin` | Role `editor` |
| :--- | :---: | :---: |
| Dashboard Admin (`/admin`) | Ya | Ya |
| CRUD Berita (`/admin/news`) | Ya | Ya |
| CRUD Pengumuman (`/admin/announcements`) | Ya | Ya |
| CRUD Katalog Komoditas (`/admin/commodities`) | Ya | Ya |
| CRUD Program Studi (`/admin/study-programs`) | Ya | Ditolak (403) |
| CRUD Fasilitas (`/admin/facilities`) | Ya | Ditolak (403) |
| Manajemen Pengguna (`/admin/users`) | Ya | Ditolak (403) |

---

## 5. Struktur Data & Basis Data
Selain tabel `users`, terdapat **5 tabel utama**:

1. **`users`**
   - `id`, `name`, `email` (unik), `password`, `role` (`admin` | `editor`), `timestamps`
2. **`study_programs`**
   - `id`, `name`, `slug` (unik), `degree`, `accreditation`, `description`, `image_path` (nullable), `timestamps`
3. **`facilities`**
   - `id`, `name`, `slug` (unik), `category`, `location`, `description`, `image_path` (nullable), `timestamps`
4. **`news`**
   - `id`, `title`, `slug` (unik), `excerpt`, `content`, `image_path` (nullable), `published_at`, `user_id` (FK), `timestamps`
5. **`announcements`**
   - `id`, `title`, `slug` (unik), `content`, `published_at`, `user_id` (FK), `timestamps`
6. **`commodities`** *(Modul Khusus Project No. 8)*
   - `id`, `name`, `scientific_name`, `slug` (unik), `category`, `plot_location`, `harvest_season`, `status` (`aktif` | `panen` | `uji_coba`), `description`, `image_path` (nullable), `is_featured` (boolean), `timestamps`

---

## 6. Aturan Teknis & Validasi
- Semua input form di sisi admin divalidasi di server (`FormRequest` / `$request->validate(...)`).
- Konten publik (`study_programs`, `facilities`, `news`, `announcements`, `commodities`) memiliki **slug unik** otomatis/tervalidasi.
- Daftar data publik maupun admin menggunakan **paginasi**.
- Gambar diunggah ke penyimpanan lokal (`storage/app/public`) pada tahap lokal, lalu dimigrasikan ke **Supabase Storage** pada tahap cloud, dan database dimigrasikan ke **PostgreSQL Supabase** (dengan Data API dinonaktifkan).

---

## 7. Kriteria Selesai (Definition of Done)
1. Seluruh halaman publik (Hero, Sambutan, Visi-Misi, Program Studi, Fasilitas, Berita, Pengumuman, Katalog Komoditas, Footer) tampil rapi pada lebar **360 px** dan **1366 px**.
2. Login dan pembatasan hak akses `admin` vs `editor` berjalan sesuai tabel RBAC.
3. CRUD admin untuk seluruh modul (termasuk `commodities`) berfungsi penuh dengan validasi server-side dan paginasi.
4. Minimal **5 feature test** berjalan dan lulus via `php artisan test`, termasuk pengujian yang membuktikan `editor` mendapat respons **403** saat mengakses `/admin/users`.
5. Aplikasi terhubung ke **PostgreSQL Supabase** + **Supabase Storage** dan berhasil di-deploy serta diakses online di **Vercel**.
