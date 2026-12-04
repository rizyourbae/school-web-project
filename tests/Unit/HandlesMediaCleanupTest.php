<?php

namespace Tests\Unit;

use App\Models\Concerns\HandlesMediaCleanup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HandlesMediaCleanupTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::dropIfExists('media_cleanup_items');
        Schema::create('media_cleanup_items', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('image')->nullable();
            $table->string('cover')->nullable();
            $table->timestamps();
        });
    }

    public function test_it_deletes_replaced_and_deleted_media_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/old.webp', 'old-bytes');
        Storage::disk('public')->put('uploads/new.webp', 'new-bytes');
        Storage::disk('public')->put('uploads/cover.webp', 'cover-bytes');

        $item = MediaCleanupItem::create([
            'title' => 'Sample',
            'image' => 'uploads/old.webp',
            'cover' => 'uploads/cover.webp',
        ]);

        $item->update([
            'image' => 'uploads/new.webp',
        ]);

        Storage::disk('public')->assertMissing('uploads/old.webp');
        Storage::disk('public')->assertExists('uploads/new.webp');
        Storage::disk('public')->assertExists('uploads/cover.webp');

        $item->delete();

        Storage::disk('public')->assertMissing('uploads/new.webp');
        Storage::disk('public')->assertMissing('uploads/cover.webp');
    }

    public function test_it_ignores_external_urls_and_missing_files(): void
    {
        Storage::fake('public');

        $item = MediaCleanupItem::create([
            'title' => 'External',
            'image' => 'https://example.com/photo.jpg',
            'cover' => 'uploads/non-existent.webp',
        ]);

        $item->update(['image' => null]);
        $item->delete();

        $this->assertDatabaseMissing('media_cleanup_items', ['id' => $item->id]);
    }
}

class MediaCleanupItem extends Model
{
    use HandlesMediaCleanup;

    protected $table = 'media_cleanup_items';

    protected $fillable = ['title', 'image', 'cover'];

    protected static array $mediaFields = ['image', 'cover'];
}
