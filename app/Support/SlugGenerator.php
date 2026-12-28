<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Pembuat slug unik berbasis Eloquent untuk konten publik.
 *
 * Dapat memeriksa beberapa model sekaligus agar slug yang dipakai pada satu
 * halaman detail bersama (berita & pengumuman) tidak saling bentrok.
 */
class SlugGenerator
{
    /**
     * @param class-string<Model> $modelClass
     * @param array<int, class-string<Model>> $otherModels
     */
    public static function uniqueFor(
        string $modelClass,
        string $source,
        ?int $ignoreId = null,
        array $otherModels = []
    ): string {
        $base = Str::slug($source) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while (self::isTaken($slug, $modelClass, $ignoreId, $otherModels)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param class-string<Model> $modelClass
     * @param array<int, class-string<Model>> $otherModels
     */
    private static function isTaken(
        string $slug,
        string $modelClass,
        ?int $ignoreId,
        array $otherModels
    ): bool {
        $exists = $modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();

        if ($exists) {
            return true;
        }

        foreach ($otherModels as $otherModel) {
            if ($otherModel::query()->where('slug', $slug)->exists()) {
                return true;
            }
        }

        return false;
    }
}
