<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 1 admin user
        $this->call(AdminUserSeeder::class);

        // Buat beberapa kategori
        foreach (['Web', 'Desktop', 'Mobile'] as $nama) {
            Category::create([
                'name' => $nama,
                'slug' => Str::slug($nama),
            ]);
        }

        // Buat 20 proyek dummy
        Project::factory(20)->create();
    }
}