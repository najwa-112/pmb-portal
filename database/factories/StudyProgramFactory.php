<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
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
            'degree' => fake()->randomElement([StudyProgram::DEGREE_D3, StudyProgram::DEGREE_D4]),
            'field' => fake()->randomElement(['Rekayasa', 'Tata Niaga']),
            'department' => 'Jurusan '.Str::title(fake()->word()),
            'description' => fake()->paragraph(),
            'topics' => [fake()->words(2, true), fake()->words(2, true), fake()->words(2, true)],
            'image_path' => null,
            'image_alt' => fake()->sentence(5),
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function d3(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree' => StudyProgram::DEGREE_D3,
        ]);
    }

    public function d4(): static
    {
        return $this->state(fn (array $attributes) => [
            'degree' => StudyProgram::DEGREE_D4,
        ]);
    }
}
