<?php

namespace Database\Factories;

use App\Models\AdmissionPath;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AdmissionPath>
 */
class AdmissionPathFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'code' => strtoupper(fake()->lexify('???')),
            'badge' => 'Jalur Seleksi',
            'subtitle' => fake()->sentence(4),
            'summary' => fake()->paragraph(),
            'description' => fake()->paragraph(),
            'level' => 'Jenjang D3 & D4',
            'requirements' => [
                fake()->sentence(),
                fake()->sentence(),
                fake()->sentence(),
            ],
            'stages' => [
                fake()->sentence(),
                fake()->sentence(),
                fake()->sentence(),
                fake()->sentence(),
            ],
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
