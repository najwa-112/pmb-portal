<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Pengelolaan upload gambar konten admin.
 *
 * Disk dibaca dari konfigurasi pmb.upload_disk agar pengembangan lokal dapat
 * memakai disk "public", sementara produksi dapat diarahkan ke Supabase Storage
 * (disk "s3") melalui environment variable tanpa mengubah controller.
 */
class ImageUploader
{
    public static function disk(): string
    {
        return (string) config('pmb.upload_disk', 'public');
    }

    public static function store(UploadedFile $file, string $folder): string
    {
        $disk = self::disk();
        $path = Storage::disk($disk)->putFile('images/'.$folder, $file);

        return Storage::disk($disk)->url($path);
    }

    /**
     * Hapus berkas hasil upload saja. Gambar bawaan (/images/...) tidak dihapus.
     */
    public static function delete(?string $path): void
    {
        if (! is_string($path) || $path === '') {
            return;
        }

        $disk = self::disk();
        $relative = self::relativePath($path, $disk);

        if ($relative !== null) {
            Storage::disk($disk)->delete($relative);
        }
    }

    private static function relativePath(string $path, string $disk): ?string
    {
        if (str_starts_with($path, '/storage/')) {
            return substr($path, strlen('/storage/'));
        }

        $baseUrl = rtrim((string) Storage::disk($disk)->url(''), '/');
        if ($baseUrl !== '' && str_starts_with($path, $baseUrl.'/')) {
            return substr($path, strlen($baseUrl) + 1);
        }

        return null;
    }
}
