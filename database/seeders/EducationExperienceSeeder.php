<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class EducationExperienceSeeder extends Seeder
{
    public function run(): void
    {
        Education::insert([
            [
                'institution' => 'SMA Negeri 6 Jakarta',
                'major'       => 'IPA',
                'degree'      => 'SMA',
                'start_year'  => 2020,
                'end_year'    => 2023,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'institution' => 'Universitas Gadjah Mada',
                'major'       => 'Teknologi Rekayasa Perangkat Lunak',
                'degree'      => 'D4',
                'start_year'  => 2023,
                'end_year'    => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

        Experience::insert([
            [
                'title'       => 'Barista',
                'company'     => 'Food & Beverage',
                'description' => 'Pengalaman kerja di bidang Food & Beverage dan pelayanan pelanggan.',
                'start_year'  => 2022,
                'end_year'    => 2023,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Project Praktikum Pemrograman Web',
                'company'     => 'Universitas Gadjah Mada',
                'description' => 'Pembuatan aplikasi web portofolio berbasis Laravel.',
                'start_year'  => 2026,
                'end_year'    => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
