<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class PostTableSeeder extends Seeder
{
    public function run(): void
    {        
        for ($i = 1; $i <= 50; $i++) {
            Project::create([
                'title' => 'Project Judul Ke-' . $i,
                'description' => 'Deskripsi untuk project judul ke-' . $i,
                'status' => 'draft',
            ]);
        }    
    }
}
