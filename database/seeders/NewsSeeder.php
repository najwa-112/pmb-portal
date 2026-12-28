<?php

namespace Database\Seeders;

use App\Models\News;
use App\Support\PublicContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed berita dari data ilustratif frontend yang sudah disetujui.
     */
    public function run(): void
    {
        foreach (PublicContent::news() as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'image_path' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'is_published' => true,
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
