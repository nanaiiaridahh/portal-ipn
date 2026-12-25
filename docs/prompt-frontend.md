# Prompt Frontend — Portal Institut Pertanian Nusantara (IPN)

Bangun seluruh tampilan publik Portal Institut Pertanian Nusantara (IPN) menggunakan **Laravel Blade + Tailwind CSS + Alpine.js** berdasarkan `docs/PRD.md`, `AGENTS.md`, dan referensi desain di folder `design/`:

1. Layout utama `resources/views/layouts/public.blade.php`:
   - Navbar sticky dengan logo IPN, tautan menu (Beranda, Profil, Program Studi, Fasilitas, Katalog Komoditas, Berita, Pengumuman), tombol Masuk Admin, serta drawer menu mobile (Alpine.js) yang rapi pada lebar **360 px** dan **1366 px**.
   - Footer institusi dengan alamat kampus, tautan cepat, dan hak cipta.
2. Halaman Beranda (`resources/views/public/home.blade.php`):
   - Hero banner bertema pertanian modern (hijau zamrud `#14532D` & aksen emas panen `#D97706`), sambutan rektor, visi-misi, sorotan Katalog Komoditas Kebun Percobaan, daftar Program Studi, Fasilitas, Berita, dan Pengumuman terbaru.
3. Halaman Modul Khusus Katalog Komoditas (`resources/views/public/commodities/index.blade.php` & `show.blade.php`):
   - Fitur pencarian kata kunci, filter kategori (`Pangan`, `Hortikultura`, `Perkebunan`, `Tanaman Obat`), paginasi, dan halaman detail berdasarkan slug unik.
4. Halaman daftar & detail untuk Program Studi, Fasilitas, Berita, dan Pengumuman dengan paginasi.
