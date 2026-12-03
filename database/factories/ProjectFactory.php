<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'image' => null,
            // ambil id kategori acak yang sudah ada
            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
}