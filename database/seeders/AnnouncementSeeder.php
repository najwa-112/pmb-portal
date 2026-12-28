<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\News;
use App\Support\PublicContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class AnnouncementSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed pengumuman dari data ilustratif frontend yang sudah disetujui.
     *
     * Berita dan pengumuman berbagi halaman detail /berita/{slug}, sehingga
     * bentrok slug lintas kedua tabel harus dicegah.
     */
    public function run(): void
    {
        $items = PublicContent::announcements();
        $slugs = array_column($items, 'slug');

        if (count($slugs) !== count(array_unique($slugs))) {
            throw new RuntimeException('Terdapat slug pengumuman yang duplikat di PublicContent.');
        }

        $conflicts = News::query()
            ->whereIn('slug', $slugs)
            ->pluck('slug')
            ->all();

        if ($conflicts !== []) {
            throw new RuntimeException(
                'Slug pengumuman bentrok dengan berita: '.implode(', ', $conflicts)
            );
        }

        foreach ($items as $item) {
            Announcement::updateOrCreate(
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
