<?php

namespace Database\Factories;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecipeFactory extends Factory
{
    protected $model = Recipe::class;

    public function definition(): array
    {
        $categories = ['Sarapan', 'Lauk Utama', 'Dessert'];
        
        return [
            'nama_masakan' => $this->faker->words(3, true),
            'kategori' => $this->faker->randomElement($categories),
            'bahan_bahan' => $this->faker->paragraphs(3, true),
            'cara_membuat' => $this->faker->paragraphs(5, true),
            'foto' => 'resep/placeholder-' . $this->faker->numberBetween(1, 3) . '.jpg', // Ganti dengan path placeholder real
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}