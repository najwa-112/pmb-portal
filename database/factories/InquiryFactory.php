<?php

namespace Database\Factories;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'whatsapp' => '08'.fake()->numerify('##########'),
            'school_name' => 'SMA '.fake()->city(),
            'study_program' => 'D3 Teknik Informatika',
            'admission_path' => 'snbp',
            'message' => fake()->optional()->sentence(),
            'status' => Inquiry::STATUS_BARU,
        ];
    }

    public function processed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Inquiry::STATUS_DIPROSES,
        ]);
    }

    public function forPath(AdmissionPath $path): static
    {
        return $this->state(fn (array $attributes) => [
            'admission_path' => $path->slug,
            'admission_path_id' => $path->id,
        ]);
    }

    public function forProgram(StudyProgram $program): static
    {
        return $this->state(fn (array $attributes) => [
            'study_program' => $program->slug,
            'study_program_id' => $program->id,
        ]);
    }
}
