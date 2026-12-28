<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\PublicContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed fasilitas kampus dari data ilustratif frontend yang sudah disetujui.
     */
    public function run(): void
    {
        foreach (PublicContent::facilities() as $index => $facility) {
            Facility::updateOrCreate(
                ['slug' => Str::slug($facility['title'])],
                [
                    'name' => $facility['title'],
                    'category' => $facility['category'],
                    'description' => $facility['description'],
                    'image_path' => $facility['image'],
                    'image_alt' => $facility['image_alt'],
                    'is_published' => true,
                    'is_featured' => $facility['featured'],
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
