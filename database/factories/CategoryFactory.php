<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Gamis & Abaya',
            'Tunik & Blouse',
            'Hijab & Pashmina',
            'Outerwear & Cardigan',
            'Skirt & Pants',
            'Batik Modern',
            'Prayer Set (Mukena)',
            'Aksesoris & Bros',
        ]);

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . fake()->unique()->numberBetween(10, 99),
            'description' => fake()->sentence(8),
        ];
    }
}
