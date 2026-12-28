<?php

namespace App\Support;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Adapter antara model Eloquent dan struktur array yang dikonsumsi Blade publik.
 *
 * Key yang dihasilkan sengaja dipertahankan agar komponen desain Stitch tidak
 * perlu diubah. Field yang tidak memiliki kolom database diturunkan atau
 * diberi fallback di sini.
 */
class PublicContentPresenter
{
    private const PATH_BADGE_STYLES = ['terracotta', 'beige', 'soft'];

    private const DEFAULT_IMAGE = '/images/hero_campus_vokasi.jpg';

    private const DEFAULT_FACILITY_IMAGE = '/images/fasilitas_lab.jpg';

    /**
     * @param  Collection<int, AdmissionPath>  $paths
     * @return array<int, array<string, mixed>>
     */
    public static function admissionPaths(Collection $paths): array
    {
        return $paths->map(fn (AdmissionPath $path): array => [
            'slug' => $path->slug,
            'code' => filled($path->code) ? $path->code : $path->name,
            'badge' => filled($path->badge) ? $path->badge : 'Jalur Seleksi',
            'badge_style' => self::pathBadgeStyle($path),
            'title' => $path->name,
            'subtitle' => (string) $path->subtitle,
            'summary' => (string) $path->summary,
            'level' => (string) $path->level,
            'overview' => (string) $path->description,
            'requirements' => self::stringList($path->requirements),
            'stages' => self::stringList($path->stages),
        ])->values()->all();
    }

    /**
     * @param  Collection<int, News>  $news
     * @return array<int, array<string, mixed>>
     */
    public static function news(Collection $news): array
    {
        return $news->map(fn (News $item): array => self::publication($item, 'Berita'))->values()->all();
    }

    /**
     * @param  Collection<int, Announcement>  $announcements
     * @return array<int, array<string, mixed>>
     */
    public static function announcements(Collection $announcements): array
    {
        return $announcements->map(fn (Announcement $item): array => self::publication($item, 'Pengumuman'))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function publication(News|Announcement $model, string $type): array
    {
        return [
            'slug' => $model->slug,
            'type' => $type,
            'category' => filled($model->category) ? $model->category : $type,
            'title' => $model->title,
            'excerpt' => (string) $model->excerpt,
            'image' => self::imageUrl($model->image_path),
            'image_alt' => filled($model->image_alt) ? $model->image_alt : $model->title,
            'published_at' => self::formatDate($model->published_at),
            'body' => self::paragraphs($model->body),
        ];
    }

    /**
     * @param  Collection<int, Facility>  $facilities
     * @return array<int, array<string, mixed>>
     */
    public static function facilities(Collection $facilities): array
    {
        return $facilities->map(fn (Facility $facility): array => [
            'slug' => $facility->slug,
            'title' => $facility->name,
            'category' => filled($facility->category) ? $facility->category : 'Fasilitas Kampus',
            'field' => filled($facility->category) ? $facility->category : 'Sarana Kampus',
            'image' => self::imageUrl($facility->image_path, self::DEFAULT_FACILITY_IMAGE),
            'image_alt' => filled($facility->image_alt) ? $facility->image_alt : $facility->name,
            'description' => (string) $facility->description,
            'detail' => (string) $facility->description,
            'featured' => (bool) $facility->is_featured,
            'badge_style' => $facility->is_featured ? 'terracotta' : 'tint',
        ])->values()->all();
    }

    /**
     * Gaya badge jalur seleksi ditentukan secara deterministik dari urutan data
     * jalur di database, sehingga konsisten dengan data yang dikelola admin.
     */
    private static function pathBadgeStyle(AdmissionPath $path): string
    {
        $position = max(0, (int) $path->sort_order - 1);

        return self::PATH_BADGE_STYLES[$position % count(self::PATH_BADGE_STYLES)];
    }

    private static function imageUrl(?string $path, string $fallback = self::DEFAULT_IMAGE): string
    {
        return filled($path) ? $path : $fallback;
    }

    private static function formatDate(mixed $date): ?string
    {
        return $date instanceof CarbonInterface ? $date->format('d M Y') : null;
    }

    /**
     * @return array<int, string>
     */
    private static function stringList(mixed $value): array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = json_last_error() === JSON_ERROR_NONE && is_array($decoded)
                ? $decoded
                : (preg_split('/\R+/', trim($value)) ?: []);
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(
            array_map(fn (mixed $item): string => trim(strip_tags((string) $item)), $value),
            fn (string $item): bool => $item !== ''
        ));
    }

    /**
     * Model meng-cast body ke array, namun data lama/factory dapat berupa teks
     * paragraf atau HTML. Normalisasi menjaga Blade menerima array paragraf.
     *
     * @return array<int, string>
     */
    private static function paragraphs(mixed $body): array
    {
        if (is_string($body)) {
            $trimmed = trim($body);

            if ($trimmed === '') {
                return [];
            }

            $decoded = json_decode($trimmed, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $body = $decoded;
            } elseif (str_contains($trimmed, '<')) {
                $parts = preg_split('/<\/p>\s*<p[^>]*>|<br\s*\/?>/i', $trimmed) ?: [];
                $body = array_map(fn (string $part): string => trim(strip_tags($part)), $parts);
            } else {
                $body = preg_split('/\R+/', $trimmed) ?: [];
            }
        }

        if (! is_array($body)) {
            return [];
        }

        return array_values(array_filter(
            array_map(fn (mixed $paragraph): string => trim(strip_tags((string) $paragraph)), $body),
            fn (string $paragraph): bool => $paragraph !== ''
        ));
    }
}
