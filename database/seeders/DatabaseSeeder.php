<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@ipn.ac.id');
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator IPN',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@ipn.ac.id'],
            [
                'name' => 'Editor Konten IPN',
                'password' => Hash::make('password'),
                'role' => 'editor',
            ]
        );

        $programs = [
            [
                'name' => 'Agronomi dan Hortikultura',
                'slug' => 'agronomi-dan-hortikultura',
                'degree' => 'S1',
                'accreditation' => 'Unggul (A)',
                'description' => 'Mempelajari pemuliaan tanaman, budidaya lahan presisi, serta pengelolaan kebun percobaan berkelanjutan.',
            ],
            [
                'name' => 'Agribisnis Terapan',
                'slug' => 'agribisnis-terapan',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali (B)',
                'description' => 'Mengintegrasikan manajemen rantai pasok pangan, pemasaran komoditas, dan kewirausahaan agroindustri.',
            ],
            [
                'name' => 'Teknologi Hasil Pertanian',
                'slug' => 'teknologi-hasil-pertanian',
                'degree' => 'S1',
                'accreditation' => 'Unggul (A)',
                'description' => 'Berfokus pada pascapanen, rekayasa pangan fungsional, dan standar mutu produk pertanian.',
            ],
            [
                'name' => 'Teknologi Produksi Tanaman Pangan',
                'slug' => 'teknologi-produksi-tanaman-pangan',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali (B)',
                'description' => 'Program vokasi yang menyiapkan praktisi lapangan ahli dalam mekanisasi dan budidaya komoditas pangan.',
            ],
        ];

        foreach ($programs as $item) {
            StudyProgram::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $facilities = [
            [
                'name' => 'Kebun Percobaan Terpadu Nusantara',
                'slug' => 'kebun-percobaan-terpadu-nusantara',
                'category' => 'Lahan Riset',
                'location' => 'Blok Selatan Kampus (42 Ha)',
                'description' => 'Lahan percobaan utama untuk pengujian varietas padi, palawija, hortikultura, dan tanaman perkebunan.',
            ],
            [
                'name' => 'Greenhouse Hidroponik Presisi',
                'slug' => 'greenhouse-hidroponik-presisi',
                'category' => 'Greenhouse',
                'location' => 'Zona Riset B',
                'description' => 'Fasilitas budidaya terkontrol dengan sensor iklim mikro dan fertigasi otomatis untuk komoditas bernilai tinggi.',
            ],
            [
                'name' => 'Laboratorium Kultur Jaringan & Bioteknologi',
                'slug' => 'laboratorium-kultur-jaringan-bioteknologi',
                'category' => 'Laboratorium',
                'location' => 'Gedung Agronomi Lt. 2',
                'description' => 'Mendukung perbanyakan bibit unggul bebas penyakit dan analisis genetik tanaman.',
            ],
            [
                'name' => 'Unit Pengolahan Pascapanen & Mutu',
                'slug' => 'unit-pengolahan-pascapanen-mutu',
                'category' => 'Workshop',
                'location' => 'Gedung THP Lt. 1',
                'description' => 'Sarana praktikum pengeringan, pengemasan, dan uji organoleptik hasil panen kebun percobaan.',
            ],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $newsList = [
            [
                'title' => 'Panen Raya Padi Inpari IPN-8 Hasil Riset Kebun Percobaan',
                'slug' => 'panen-raya-padi-inpari-ipn-8',
                'excerpt' => 'Mahasiswa dan dosen Agronomi sukses memanen varietas padi tahan kekeringan dengan produktivitas 8,4 ton per hektar.',
                'content' => "Tim riset Fakultas Pertanian IPN melaksanakan panen raya varietas Padi Inpari IPN-8 di Petak A1 Kebun Percobaan Terpadu. Varietas ini menunjukkan ketahanan tinggi terhadap cekaman kekeringan dan serangan wereng.\n\nHasil panen akan didistribusikan sebagai benih sebar kepada kelompok tani mitra di Kalimantan dan Jawa.",
                'published_at' => now()->subDays(2),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'IPN Resmikan Greenhouse Smart Farming Berbasis IoT',
                'slug' => 'ipn-resmikan-greenhouse-smart-farming-iot',
                'excerpt' => 'Fasilitas baru dilengkapi sensor kelembapan tanah, suhu udara, dan sistem irigasi tetes otomatis.',
                'content' => "Institut Pertanian Nusantara resmi mengoperasikan Greenhouse Smart Farming sebagai laboratorium hidup bagi mahasiswa lintas program studi.\n\nPenggunaan sensor terintegrasi memungkinkan pemantauan pertumbuhan Melon Golden IPN-3 dan paprika secara real-time.",
                'published_at' => now()->subDays(5),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Kerja Sama Riset Hilirisasi Kopi Liberika Lahan Gambut',
                'slug' => 'kerja-sama-riset-hilirisasi-kopi-liberika',
                'excerpt' => 'IPN menggandeng koperasi petani untuk meningkatkan mutu fermentasi biji kopi lokal.',
                'content' => "Program Studi Teknologi Hasil Pertanian bersama pengelola kebun percobaan meluncurkan pendampingan pengolahan pascapanen kopi liberika.\n\nFokus utama kegiatan adalah standardisasi kadar air dan profil sangrai untuk menembus pasar ekspor.",
                'published_at' => now()->subDays(9),
                'user_id' => $editor->id,
            ],
        ];

        foreach ($newsList as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $announcements = [
            [
                'title' => 'Jadwal Pendaftaran Praktikum Lapang Kebun Percobaan Semester Genap',
                'slug' => 'jadwal-pendaftaran-praktikum-lapang-kebun-percobaan',
                'content' => 'Mahasiswa semester IV dan VI wajib mendaftarkan kelompok praktikum lapang melalui koordinator program studi paling lambat 10 Januari 2027.',
                'published_at' => now()->subDay(),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Open Recruitment Asisten Riset Katalog Komoditas 2027',
                'slug' => 'open-recruitment-asisten-riset-komoditas-2027',
                'content' => 'Unit Kebun Percobaan membuka kesempatan bagi 15 mahasiswa aktif untuk menjadi asisten pendataan pertumbuhan dan panen komoditas.',
                'published_at' => now()->subDays(4),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Kunjungan Edukasi Mitra Sekolah & Kelompok Tani',
                'slug' => 'kunjungan-edukasi-mitra-sekolah-kelompok-tani',
                'content' => 'Permohonan kunjungan edukasi ke Kebun Percobaan IPN dapat diajukan minimal 7 hari kerja sebelum tanggal pelaksanaan.',
                'published_at' => now()->subDays(7),
                'user_id' => $admin->id,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $commodities = [
            [
                'name' => 'Padi Inpari Nusantara IPN-8',
                'scientific_name' => 'Oryza sativa L.',
                'slug' => 'padi-inpari-nusantara-ipn-8',
                'category' => 'Pangan',
                'plot_location' => 'Petak A1 — Lahan Basah',
                'harvest_season' => '110 Hari Setelah Tanam',
                'status' => 'panen',
                'description' => 'Varietas padi unggul adaptif lahan sawah irigasi dan tadah hujan dengan potensi hasil hingga 8,4 ton/ha serta tekstur nasi pulen.',
                'is_featured' => true,
            ],
            [
                'name' => 'Melon Golden IPN-3',
                'scientific_name' => 'Cucumis melo L.',
                'slug' => 'melon-golden-ipn-3',
                'category' => 'Hortikultura',
                'plot_location' => 'Greenhouse B2',
                'harvest_season' => '65 Hari Setelah Tanam',
                'status' => 'aktif',
                'description' => 'Melon hidroponik berkulit kuning keemasan dengan tingkat kemanisan 14-16 Brix dan daging buah renyah.',
                'is_featured' => true,
            ],
            [
                'name' => 'Jagung Manis Hibrida Tropis',
                'scientific_name' => 'Zea mays saccharata',
                'slug' => 'jagung-manis-hibrida-tropis',
                'category' => 'Pangan',
                'plot_location' => 'Petak A4 — Lahan Kering',
                'harvest_season' => '72 Hari Setelah Tanam',
                'status' => 'aktif',
                'description' => 'Komoditas palawija unggulan dengan tongkol seragam, tahan penyakit bulai, dan cocok untuk rotasi tanaman.',
                'is_featured' => true,
            ],
            [
                'name' => 'Kopi Liberika Gambut',
                'scientific_name' => 'Coffea liberica',
                'slug' => 'kopi-liberica-gambut',
                'category' => 'Perkebunan',
                'plot_location' => 'Blok C1 — Agroforestri',
                'harvest_season' => 'Mei - Agustus',
                'status' => 'panen',
                'description' => 'Tanaman perkebunan adaptif lahan basah dengan aroma khas nangka dan potensi pengembangan kopi spesialti daerah.',
                'is_featured' => false,
            ],
            [
                'name' => 'Jahe Merah Rimpang Unggul',
                'scientific_name' => 'Zingiber officinale var. rubrum',
                'slug' => 'jahe-merah-rimpang-unggul',
                'category' => 'Tanaman Obat',
                'plot_location' => 'Petak D2 — Biofarmaka',
                'harvest_season' => '8 - 10 Bulan',
                'status' => 'uji_coba',
                'description' => 'Koleksi tanaman biofarmaka berkadar minyak atsiri tinggi untuk bahan baku riset fitofarmaka dan minuman herbal.',
                'is_featured' => false,
            ],
            [
                'name' => 'Cabai Rawit Merah IPN',
                'scientific_name' => 'Capsicum frutescens L.',
                'slug' => 'cabai-rawit-merah-ipn',
                'category' => 'Hortikultura',
                'plot_location' => 'Petak B5 — Mulsa Plastik',
                'harvest_season' => '75 - 90 Hari Setelah Tanam',
                'status' => 'aktif',
                'description' => 'Varietas cabai rawit berbuah lebat dengan ketahanan baik terhadap layu bakteri pada musim penghujan.',
                'is_featured' => false,
            ],
        ];

        foreach ($commodities as $item) {
            Commodity::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
