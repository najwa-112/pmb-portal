<?php

namespace Database\Seeders;

use App\Models\AdmissionPath;
use App\Support\PublicContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdmissionPathSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed jalur seleksi dari data ilustratif frontend yang sudah disetujui.
     */
    public function run(): void
    {
        foreach (PublicContent::admissionPaths() as $index => $path) {
            AdmissionPath::updateOrCreate(
                ['slug' => $path['slug']],
                [
                    'name' => $path['title'],
                    'code' => $path['code'],
                    'badge' => $path['badge'],
                    'subtitle' => $path['subtitle'],
                    'summary' => $path['summary'],
                    'description' => $path['overview'],
                    'level' => $path['level'],
                    'requirements' => $path['requirements'],
                    'stages' => $path['stages'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
