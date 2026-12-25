# Prompt Backend — Portal Institut Pertanian Nusantara (IPN)

Bangun backend aplikasi Portal Institut Pertanian Nusantara (IPN) pada **Laravel 13** sesuai `docs/PRD.md` dan `AGENTS.md`:

1. Database & Migration (MySQL lokal):
   - Tambahkan kolom `role` (`admin` | `editor`) pada tabel `users`.
   - Buat 5 tabel utama: `study_programs`, `facilities`, `news`, `announcements`, dan tabel modul khusus `commodities` (lengkap dengan `slug` unik).
2. Seeder (`DatabaseSeeder`):
   - Akun `admin@ipn.ac.id` (`admin`) dan `editor@ipn.ac.id` (`editor`), serta data contoh Program Studi, Fasilitas, Berita, Pengumuman, dan 6 data Komoditas Kebun Percobaan.
3. Middleware & RBAC (`EnsureUserHasRole`):
   - Role `admin` dapat mengakses semua modul termasuk manajemen pengguna (`users`), `study-programs`, dan `facilities`.
   - Role `editor` hanya dapat mengakses dashboard, `commodities`, `news`, dan `announcements`; akses ke `users`, `study-programs`, dan `facilities` wajib mengembalikan HTTP `403`.
4. CRUD Admin & Validasi:
   - Validasi server-side di semua controller admin, generator slug unik (`SlugGenerator`), upload gambar (`ImageUploader`), serta paginasi.
5. Pengujian (`tests/Feature/PortalFeatureTest.php`):
   - Minimal 5 feature test yang menguji halaman publik & `/komoditas`, autentikasi, penolakan `403` untuk `editor` pada `/admin/users`, CRUD `admin`, serta CRUD & validasi modul khusus `commodities`.
