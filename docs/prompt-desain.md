# Prompt Desain Google Stitch — Portal Institut Pertanian Nusantara (IPN)

Gunakan prompt di bawah ini pada Google Stitch untuk menghasilkan desain portal web institusi pertanian, lalu lakukan minimal **2 kali revisi** dan ekspor hasilnya ke folder `design/`.

---

## Prompt Utama (Desktop & Mobile)

> Design a modern, trustworthy, and clean institutional web portal for **"Institut Pertanian Nusantara (IPN)"**, an agricultural university in Indonesia.
>
> **Visual Direction & Palette:**
> - Primary color: Deep Emerald / Forest Green (`#14532D` / `#166534`)
> - Secondary / Accent color: Warm Harvest Gold (`#D97706`) & Earthy Sage (`#ECFDF5`)
> - Background: Clean Warm White (`#FAFAF9`) with crisp cards and generous whitespace
> - Typography: Clean modern sans-serif for UI/body and authoritative serif or bold sans for headings.
>
> **Screens / Sections Required:**
> 1. **Home Page (`Beranda`):**
>    - Top Navigation Bar: Logo IPN, links (Beranda, Profil, Program Studi, Fasilitas, Katalog Komoditas, Berita, Pengumuman), and "Masuk Admin" button.
>    - Hero Section: Full-width banner with headline *"Mencetak Inovator Pertanian Berkelanjutan untuk Ketahanan Pangan"*, subheadline, and two CTA buttons (*Jelajahi Komoditas* and *Lihat Program Studi*).
>    - Sambutan Rektor & Visi-Misi: Clean 2-column editorial block with rector quote card and Vision/Mission cards.
>    - Program Studi & Fasilitas: Grid cards showing degree badges (S1/D3), accreditation, and campus facilities including Experimental Gardens (*Kebun Percobaan*).
>    - **Featured Special Module — Katalog Komoditas Kebun Percobaan:** 3-4 showcase cards with commodity photo, local name, italic scientific name, category badge (Pangan/Hortikultura/Perkebunan), plot location, and harvest status pill.
>    - Berita & Pengumuman Terbaru: Split layout (news cards on left, announcement list with date badges on right).
>    - Institutional Footer: Campus address, contact info, quick links, and copyright.
> 2. **Halaman Katalog Komoditas Kebun Percobaan (`/komoditas`):**
>    - Header with search bar and category filter pills (*Semua, Pangan, Hortikultura, Perkebunan, Tanaman Obat*).
>    - Responsive 3-column grid (desktop 1366px) / 1-column stack (mobile 360px) displaying commodity cards with image, local name, scientific name, plot location, status badge, and "Lihat Detail" link.
> 3. **Halaman Detail Komoditas (`/komoditas/{slug}`):**
>    - Breadcrumb, large commodity image, metadata table (Nama Ilmiah, Kategori, Lokasi Petak, Musim Panen, Status), full description, and related commodities.
> 4. **Panel Admin & CRUD Komoditas (`/admin/commodities`):**
>    - Clean sidebar navigation (Dashboard, Berita, Pengumuman, Komoditas, Program Studi, Fasilitas, Manajemen Pengguna), top user role badge, KPI summary cards, and data table with Add/Edit/Delete actions.

---

## Catatan Revisi (Minimal 2x di Stitch)
- **Revisi 1:** Perjelas hierarki tipografi pada bagian Katalog Komoditas (tampilkan nama ilmiah miring dan badge status panen dengan kontras lebih tinggi) serta rapikan spacing antar-section di viewport mobile (360 px).
- **Revisi 2:** Tambahkan filter kategori dan search bar yang lebih menonjol di halaman Katalog Komoditas, serta pastikan tombol navigasi mobile (hamburger menu) dan sidebar admin konsisten dengan warna primer hijau zamrud.
