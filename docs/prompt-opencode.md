# Kumpulan Prompt OpenCode (Tahap 4 & Tahap 5)

Salin dan tempelkan prompt di bawah ini ke **OpenCode** secara berurutan (satu per satu). Setelah selesai tiap tahap/bagian, beri tahu saya **"selesai"** agar saya periksa dan uji hasilnya.

---

## TAHAP 4 — Frontend Publik (Tanpa Migration)

```text
Baca AGENTS.md, docs/PRD.md, dan seluruh file di folder design/.
Tugas: bangun FRONTEND publik Portal Institut Pertanian Nusantara (IPN) saja.

Ketentuan:
1. Buat layout Blade utama (resources/views/layouts/public.blade.php) dengan komponen navbar responsif (menu desktop + drawer mobile dengan Alpine.js) dan footer institusi.
2. Buat halaman publik berikut sesuai docs/PRD.md:
   - Beranda (/): Hero section, Sambutan Rektor, Visi & Misi, ringkasan Program Studi, Fasilitas, cuplikan Modul Khusus Katalog Komoditas Kebun Percobaan, Berita & Pengumuman terbaru, dan Footer.
   - Program Studi (/program-studi & /program-studi/{slug}).
   - Fasilitas (/fasilitas) dengan filter kategori.
   - Berita (/berita & /berita/{slug}) dengan pencarian.
   - Pengumuman (/pengumuman & /pengumuman/{slug}).
   - Modul Khusus Katalog Komoditas Kebun Percobaan (/komoditas & /komoditas/{slug}) dengan pencarian kata kunci dan filter kategori (Pangan, Hortikultura, Perkebunan, Tanaman Obat).
3. Gunakan Tailwind CSS dan Alpine.js melalui Vite (@vite), bukan CDN.
4. Ikuti palet warna dan gaya visual pada design/DESIGN.md (Hijau Zamrud #14532D, Emas Panen #D97706, latar #FAFAF9) serta pastikan tampilan rapi pada lebar 360 px (mobile) dan 1366 px (desktop).
5. Gunakan data contoh sementara di controller (belum perlu membuat migration atau menyentuh database).

Tampilkan rencana terlebih dahulu sebelum mengubah kode. Setelah selesai, jalankan `npm run build` dan periksa semua route publik.
```

---

## TAHAP 5 — Backend MySQL

Pastikan database MySQL `portal_ipn` sudah aktif di XAMPP dan `.env` sudah mengarah ke MySQL lokal sebelum menjalankan prompt berikut satu per satu.

### Bagian 5(a): Migration, Model, Relasi, Factory, dan Seeder

```text
Baca AGENTS.md dan docs/PRD.md.
Tugas (Tahap 5a): Berdasarkan docs/PRD.md, buat migration, model, relasi, factory, dan seeder untuk database MySQL lokal (portal_ipn):
1. Tambahkan kolom `role` (default 'editor') ke tabel `users`.
2. Buat tabel dan model: `study_programs`, `facilities`, `news`, `announcements`, dan modul khusus `commodities` dengan kolom `slug` unik.
3. Buat seeder (DatabaseSeeder) yang mengisi data awal Program Studi, Fasilitas, Berita, Pengumuman, dan 6+ Komoditas Kebun Percobaan, serta akun awal menggunakan nilai `ADMIN_EMAIL` / `ADMIN_PASSWORD` dari `.env` (jangan menulis kredensial keras di kode).
4. Semua query dan schema harus portabel ke PostgreSQL (gunakan Eloquent/Schema Builder standar, hindari raw SQL atau fungsi khusus MySQL).
```

### Bagian 5(b): Autentikasi, Role `admin`/`editor`, dan Feature Test 403

```text
Baca AGENTS.md dan docs/PRD.md.
Tugas (Tahap 5b): Bangun sistem autentikasi dan pembatasan hak akses (RBAC):
1. Buat halaman login (/login), proses login, dan logout (tanpa registrasi publik). Batasi percobaan login (rate limiting).
2. Buat middleware `EnsureUserHasRole` (dan Policy jika diperlukan) untuk memisahkan 2 role resmi: `admin` dan `editor`.
   - `admin`: akses semua modul (`/admin`, `news`, `announcements`, `commodities`, `study-programs`, `facilities`, `users`).
   - `editor`: hanya dapat mengakses dashboard (`/admin`), `news`, `announcements`, dan `commodities`. Akses ke `users`, `study-programs`, dan `facilities` wajib mengembalikan HTTP `403`.
3. Buat feature test (`php artisan test`) termasuk test yang membuktikan tamu diarahkan ke `/login` dan role `editor` mendapat respons `403` saat mengakses `/admin/users`.
```

### Bagian 5(c): CRUD Admin Semua Modul, Unggah Gambar, dan Integrasi Data Publik

```text
Baca AGENTS.md dan docs/PRD.md.
Tugas (Tahap 5c): Bangun CRUD panel admin lengkap dan hubungkan halaman publik dengan data database:
1. Buat CRUD admin untuk `commodities`, `news`, `announcements`, `study-programs`, `facilities`, dan `users` sesuai tampilan pada `design/admin-komoditas.html`.
2. Terapkan Form Request / validasi server-side, slug unik otomatis, paginasi pada daftar publik dan admin, serta pencarian menggunakan `whereLike` / Eloquent standar yang portabel ke PostgreSQL.
3. Unggah gambar melalui Laravel `Storage` menggunakan disk dari konfigurasi (`config('filesystems.default')`), bukan path statis `public/`.
4. Ganti data contoh pada controller publik dengan query database asli dari Eloquent.
5. Pastikan minimal 5 feature test di `php artisan test` lulus semua (termasuk CRUD modul khusus `commodities` dan tampil di `/komoditas/{slug}`).
```
