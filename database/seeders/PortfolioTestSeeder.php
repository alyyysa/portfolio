<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioTestSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['name' => 'Web Application', 'slug' => 'web-application'],
            ['name' => 'Mobile App', 'slug' => 'mobile-app'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
            ['name' => 'API Service', 'slug' => 'api-service'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name']]
            );
        }

        $technologiesData = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'Vue.js', 'slug' => 'vue-js'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css'],
            ['name' => 'Bootstrap', 'slug' => 'bootstrap'],
            ['name' => 'MySQL', 'slug' => 'mysql'],
            ['name' => 'Flutter', 'slug' => 'flutter'],
        ];

        $technologies = [];
        foreach ($technologiesData as $tech) {
            $technologies[$tech['slug']] = Technology::firstOrCreate(
                ['slug' => $tech['slug']],
                ['name' => $tech['name']]
            );
        }

        $existingProjects = Project::whereNull('slug')->get();
        foreach ($existingProjects as $index => $ep) {
            $baseSlug = Str::slug($ep->title ?: ('project-lama-' . ($index + 1)));
            $slug = $baseSlug;
            $counter = 1;
            while (Project::where('slug', $slug)->where('id', '!=', $ep->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $ep->update([
                'slug'              => $slug,
                'status'            => 'published',
                'short_description' => $ep->short_description ?? 'Deskripsi singkat untuk ' . $ep->title,
                'category_id'       => $ep->category_id ?? $categories['web-application']->id,
                'project_date'      => $ep->project_date ?? now()->subDays($index * 10)->toDateString(),
            ]);
            $ep->technologies()->syncWithoutDetaching([
                $technologies['laravel']->id,
                $technologies['mysql']->id,
            ]);
        }

        $sampleProjects = [
            [
                'title' => 'E-Commerce Laravel Platform',
                'category' => 'web-application',
                'short_description' => 'Platform e-commerce lengkap dengan payment gateway dan cart.',
                'description' => 'Aplikasi e-commerce berbasis Laravel dengan integrasi payment gateway, manajemen inventori, dan analitik penjualan.',
                'status' => 'published',
                'project_date' => '2026-01-15',
                'is_featured' => true,
                'project_url' => 'https://ecommerce.example.com',
                'repository_url' => 'https://github.com/example/ecommerce-laravel',
                'techs' => ['laravel', 'bootstrap', 'mysql'],
            ],
            [
                'title' => 'Laravel Blog & Portfolio',
                'category' => 'web-application',
                'short_description' => 'Blog pribadi dan showcase portfolio dengan markdown editor.',
                'description' => 'Sistem blog dan portofolio interaktif yang dibangun menggunakan Laravel dan Tailwind CSS.',
                'status' => 'published',
                'project_date' => '2026-02-10',
                'is_featured' => true,
                'project_url' => 'https://blog.example.com',
                'repository_url' => 'https://github.com/example/laravel-blog',
                'techs' => ['laravel', 'tailwind-css', 'mysql'],
            ],
            [
                'title' => 'Task Management App',
                'category' => 'web-application',
                'short_description' => 'Aplikasi kolaborasi tim bergaya Kanban dengan real-time update.',
                'description' => 'Kanban board untuk pelacakan tugas tim berbasis Vue.js dan backend Laravel REST API.',
                'status' => 'published',
                'project_date' => '2026-03-01',
                'is_featured' => false,
                'project_url' => 'https://task.example.com',
                'repository_url' => 'https://github.com/example/task-app',
                'techs' => ['laravel', 'vue-js', 'tailwind-css', 'mysql'],
            ],
            [
                'title' => 'Flutter Food Delivery App',
                'category' => 'mobile-app',
                'short_description' => 'Aplikasi pemesanan makanan dengan pelacakan kurir real-time.',
                'description' => 'Aplikasi mobile cross-platform menggunakan Flutter dengan backend Laravel API dan Google Maps.',
                'status' => 'published',
                'project_date' => '2026-03-20',
                'is_featured' => true,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/flutter-food',
                'techs' => ['flutter', 'laravel', 'mysql'],
            ],
            [
                'title' => 'Company Profile UI Kit',
                'category' => 'ui-ux-design',
                'short_description' => 'Desain modern untuk landing page startup teknologi.',
                'description' => 'Design system dan wireframe interaktif lengkap untuk website company profile.',
                'status' => 'published',
                'project_date' => '2026-04-05',
                'is_featured' => false,
                'project_url' => 'https://figma.example.com/company-profile',
                'repository_url' => null,
                'techs' => ['tailwind-css'],
            ],
            [
                'title' => 'Payment Gateway API Service',
                'category' => 'api-service',
                'short_description' => 'Microservice integrasi pembayaran digital aman dan cepat.',
                'description' => 'REST API mikro-layanan untuk transaksi pembayaran, webhook handler, dan rekonsiliasi otomatis.',
                'status' => 'published',
                'project_date' => '2026-04-18',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/payment-api',
                'techs' => ['laravel', 'mysql'],
            ],
            [
                'title' => 'Hospital Information System',
                'category' => 'web-application',
                'short_description' => 'Sistem rekam medis dan antrean pasien rumah sakit.',
                'description' => 'Aplikasi rumah sakit berbasis web untuk manajemen rekam medis elektronik, jadwal dokter, dan apotek.',
                'status' => 'published',
                'project_date' => '2026-05-02',
                'is_featured' => false,
                'project_url' => 'https://hospital.example.com',
                'repository_url' => null,
                'techs' => ['laravel', 'bootstrap', 'mysql'],
            ],
            [
                'title' => 'Fitness Tracker Mobile',
                'category' => 'mobile-app',
                'short_description' => 'Pelacak langkah harian dan pengukur kalori berbasis Flutter.',
                'description' => 'Aplikasi kesehatan mobile untuk mencatat aktivitas workout, menghitung kalori, dan grafik progres.',
                'status' => 'published',
                'project_date' => '2026-05-25',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/fitness-tracker',
                'techs' => ['flutter'],
            ],
            [
                'title' => 'Inventory Management System',
                'category' => 'web-application',
                'short_description' => 'Pencatatan stok gudang berbasis barcode scan dan laporan PDF.',
                'description' => 'Sistem pergudangan untuk memantau keluar masuk barang, notifikasi stok menipis, dan cetak invoice.',
                'status' => 'published',
                'project_date' => '2026-06-11',
                'is_featured' => false,
                'project_url' => 'https://inventory.example.com',
                'repository_url' => 'https://github.com/example/inventory',
                'techs' => ['laravel', 'vue-js', 'mysql'],
            ],
            [
                'title' => 'Point of Sales React Native',
                'category' => 'mobile-app',
                'short_description' => 'Aplikasi kasir kasir pintar untuk UMKM kasir offline dan online.',
                'description' => 'Aplikasi POS mobile yang mendukung cetak struk thermal via Bluetooth dan sinkronisasi cloud.',
                'status' => 'published',
                'project_date' => '2026-07-04',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/pos-react',
                'techs' => ['react'],
            ],
            [
                'title' => 'Sistem Manajemen Perpustakaan Kampus',
                'category' => 'web-application',
                'short_description' => 'Aplikasi peminjaman buku, denda otomatis, dan katalog OPAC.',
                'description' => 'Sistem perpustakaan digital untuk mengelola koleksi buku, peminjaman mahasiswa, dan perhitungan denda keterlambatan.',
                'status' => 'published',
                'project_date' => '2026-07-12',
                'is_featured' => false,
                'project_url' => 'https://library.example.com',
                'repository_url' => 'https://github.com/example/campus-library',
                'techs' => ['laravel', 'tailwind-css', 'mysql'],
            ],
            [
                'title' => 'Aplikasi Absensi QR Code',
                'category' => 'mobile-app',
                'short_description' => 'Presensi karyawan dan mahasiswa menggunakan scan QR dinamis.',
                'description' => 'Aplikasi absensi berbasis Flutter dengan validasi lokasi GPS dan QR Code yang berganti setiap menit.',
                'status' => 'published',
                'project_date' => '2026-07-20',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/qr-attendance',
                'techs' => ['flutter', 'laravel', 'mysql'],
            ],
            [
                'title' => 'Dashboard Analitik Penjualan UMKM',
                'category' => 'web-application',
                'short_description' => 'Visualisasi omzet harian, produk terlaris, dan laporan laba rugi.',
                'description' => 'Dashboard interaktif menggunakan Vue.js dan Laravel API untuk membantu pemilik UMKM memantau performa bisnis.',
                'status' => 'published',
                'project_date' => '2026-07-28',
                'is_featured' => false,
                'project_url' => 'https://analytics.example.com',
                'repository_url' => 'https://github.com/example/umkm-analytics',
                'techs' => ['laravel', 'vue-js', 'tailwind-css'],
            ],
            [
                'title' => 'Redesign Aplikasi Mobile Banking',
                'category' => 'ui-ux-design',
                'short_description' => 'Eksplorasi desain antarmuka perbankan yang bersih dan aksesibel.',
                'description' => 'Studi kasus UI/UX untuk menyederhanakan alur transfer, pembayaran QRIS, dan pengelolaan tabungan.',
                'status' => 'published',
                'project_date' => '2026-08-05',
                'is_featured' => false,
                'project_url' => 'https://figma.example.com/mobile-banking',
                'repository_url' => null,
                'techs' => ['tailwind-css'],
            ],
            [
                'title' => 'Notification & Webhook Microservice',
                'category' => 'api-service',
                'short_description' => 'Layanan pengiriman email, WhatsApp, dan webhook berbasis queue.',
                'description' => 'REST API terpusat untuk menangani antrean notifikasi asinkron dengan mekanisme retry otomatis.',
                'status' => 'published',
                'project_date' => '2026-08-14',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/notif-service',
                'techs' => ['laravel', 'mysql'],
            ],
            [
                'title' => 'Portal Event & Tiket Seminar',
                'category' => 'web-application',
                'short_description' => 'Pendaftaran peserta seminar kampus lengkap dengan e-ticket PDF.',
                'description' => 'Platform manajemen acara kampus untuk pendaftaran peserta, check-in panitia, dan pengiriman sertifikat.',
                'status' => 'published',
                'project_date' => '2026-08-22',
                'is_featured' => false,
                'project_url' => 'https://event.example.com',
                'repository_url' => 'https://github.com/example/event-portal',
                'techs' => ['laravel', 'bootstrap', 'mysql'],
            ],
            [
                'title' => 'Catatan Keuangan Pribadi',
                'category' => 'mobile-app',
                'short_description' => 'Aplikasi pencatat pemasukan, pengeluaran, dan target tabungan.',
                'description' => 'Aplikasi mobile ringan untuk membantu mahasiswa mengatur anggaran bulanan dengan grafik kategori.',
                'status' => 'published',
                'project_date' => '2026-09-01',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://github.com/example/expense-tracker',
                'techs' => ['flutter'],
            ],
            [
                'title' => 'Design System Aplikasi Edukasi',
                'category' => 'ui-ux-design',
                'short_description' => 'Komponen UI reusable dan panduan tipografi untuk platform belajar.',
                'description' => 'Dokumentasi design system mencakup token warna, komponen form, kartu materi, dan mode gelap.',
                'status' => 'published',
                'project_date' => '2026-09-10',
                'is_featured' => false,
                'project_url' => 'https://figma.example.com/edu-design-system',
                'repository_url' => null,
                'techs' => ['tailwind-css', 'react'],
            ],
            [
                'title' => 'Shortlink & Analytics API',
                'category' => 'api-service',
                'short_description' => 'Layanan pemendek tautan dengan pelacakan jumlah klik dan referrer.',
                'description' => 'API cepat berbasis Laravel dengan rate limiting dan caching untuk redirect URL serta statistik klik.',
                'status' => 'published',
                'project_date' => '2026-09-18',
                'is_featured' => false,
                'project_url' => 'https://short.example.com',
                'repository_url' => 'https://github.com/example/shortlink-api',
                'techs' => ['laravel', 'mysql'],
            ],
            [
                'title' => 'Sistem Pemesanan Ruang Rapat',
                'category' => 'web-application',
                'short_description' => 'Booking ruangan kantor bebas bentrok dengan kalender interaktif.',
                'description' => 'Aplikasi web internal untuk reservasi ruang rapat, persetujuan admin, dan notifikasi jadwal.',
                'status' => 'published',
                'project_date' => '2026-09-25',
                'is_featured' => false,
                'project_url' => 'https://booking.example.com',
                'repository_url' => 'https://github.com/example/room-booking',
                'techs' => ['laravel', 'vue-js', 'tailwind-css', 'mysql'],
            ],
            [
                'title' => 'Secret Project Masih Draft',
                'category' => 'web-application',
                'short_description' => 'Project rahasia yang belum dipublikasikan.',
                'description' => 'Project ini berstatus draft dan tidak boleh tampil di halaman publik /portfolio/projects.',
                'status' => 'draft',
                'project_date' => '2026-08-01',
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => null,
                'techs' => ['laravel'],
            ],
        ];

        foreach ($sampleProjects as $pData) {
            $techNames = $pData['techs'];
            unset($pData['techs']);

            $catKey = $pData['category'];
            $pData['category_id'] = $categories[$catKey]->id ?? null;
            unset($pData['category']);

            $baseSlug = Str::slug($pData['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Project::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $pData['slug'] = $slug;

            $project = Project::firstOrCreate(
                ['title' => $pData['title']],
                $pData
            );

            $attachIds = [];
            foreach ($techNames as $tKey) {
                if (isset($technologies[$tKey])) {
                    $attachIds[] = $technologies[$tKey]->id;
                }
            }
            if (!empty($attachIds)) {
                $project->technologies()->sync($attachIds);
            }
        }
    }
}
