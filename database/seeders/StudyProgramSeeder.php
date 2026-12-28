<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Support\PublicContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed program studi dari data ilustratif frontend yang sudah disetujui.
     *
     * Kolom key dari PublicContent dipakai sebagai slug agar prefill
     * formulir minat (?prodi=...) tetap sesuai.
     */
    public function run(): void
    {
        foreach (PublicContent::studyPrograms() as $index => $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['key']],
                [
                    'name' => $program['name'],
                    'degree' => $program['degree'],
                    'field' => $program['field'],
                    'department' => $program['department'],
                    'description' => $program['description'],
                    'topics' => $program['topics'],
                    'image_path' => $program['image'],
                    'image_alt' => $program['image_alt'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
