<?php

namespace Tests\Unit;

use App\Support\ImageUploadOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Tests\TestCase;

class ImageUploadOptimizerTest extends TestCase
{
    public function test_it_resizes_and_converts_uploaded_image_to_webp(): void
    {
        Storage::fake('public');

        $uploadedFile = UploadedFile::fake()->image('Foto Kegiatan Sekolah.jpg', 2400, 1600);

        $storedPath = ImageUploadOptimizer::saveAsWebp(
            file: $uploadedFile,
            directory: 'uploads/berita',
            maxWidth: 1200,
            quality: 80,
        );

        $this->assertStringStartsWith('uploads/berita/foto-kegiatan-sekolah-', $storedPath);
        $this->assertStringEndsWith('.webp', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        $savedImage = ImageManager::gd()->read(Storage::disk('public')->get($storedPath));
        $this->assertSame(1200, $savedImage->width());
        $this->assertSame(800, $savedImage->height());
    }

    public function test_it_does_not_upscale_smaller_images(): void
    {
        Storage::fake('public');

        $uploadedFile = UploadedFile::fake()->image('avatar.png', 400, 400);

        $storedPath = ImageUploadOptimizer::saveAsWebp(
            file: $uploadedFile,
            directory: 'uploads/guru_staf',
            maxWidth: 800,
        );

        Storage::disk('public')->assertExists($storedPath);

        $savedImage = ImageManager::gd()->read(Storage::disk('public')->get($storedPath));
        $this->assertSame(400, $savedImage->width());
        $this->assertSame(400, $savedImage->height());
    }
}
