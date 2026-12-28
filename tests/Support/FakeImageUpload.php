<?php

namespace Tests\Support;

use Illuminate\Http\Testing\FileFactory;
use Illuminate\Http\UploadedFile;

/**
 * Berkas gambar uji tanpa bergantung pada ekstensi GD PHP.
 *
 * UploadedFile::fake()->image() membutuhkan GD; helper ini memakai isi JPEG
 * 1x1 yang valid agar aturan validasi "image" tetap diuji secara nyata.
 */
class FakeImageUpload
{
    private const JPEG_BASE64 = '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA//2Q==';

    public static function make(string $name): UploadedFile
    {
        return (new FileFactory)->createWithContent($name, base64_decode(self::JPEG_BASE64));
    }
}
