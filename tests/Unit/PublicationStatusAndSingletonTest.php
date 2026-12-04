<?php

namespace Tests\Unit;

use App\Filament\Resources\BerandaResource;
use App\Filament\Resources\ContactResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\FacilityResource;
use App\Filament\Resources\GalleryHeroResource;
use App\Filament\Resources\GalleryResource;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\ProfileResource;
use App\Filament\Resources\ProfileResource\RelationManagers\TimelinesRelationManager;
use App\Filament\Resources\TeacherResource;
use App\Models\Beranda;
use App\Models\Event;
use App\Models\News;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublicationStatusAndSingletonTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('news', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author')->nullable();
            $table->date('date');
            $table->string('image')->nullable();
            $table->string('category')->nullable();
            $table->string('status', 20)->default('published');
            $table->timestamp('published_at')->nullable();
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('title_schedule')->nullable();
            $table->date('event_date');
            $table->string('event_time')->nullable();
            $table->string('location');
            $table->string('status', 20)->default('published');
            $table->timestamp('published_at')->nullable();
            $table->text('content');
            $table->json('schedule')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('berandas', function (Blueprint $table): void {
            $table->id();
            $table->string('header')->nullable();
            $table->string('judul_1');
            $table->string('judul_2');
            $table->string('keterangan_1');
            $table->string('keterangan_2');
            $table->string('keterangan_3');
            $table->string('keterangan_4');
            $table->text('visi_depan');
            $table->text('misi_depan');
            $table->text('nilai_depan');
            $table->boolean('announcement_active')->default(false);
            $table->timestamps();
        });
    }

    public function test_publication_scopes_filter_draft_and_scheduled_records(): void
    {
        $publishedNow = News::create([
            'title' => 'Berita Tayang',
            'date' => today(),
            'content' => 'Konten',
            'status' => News::STATUS_PUBLISHED,
        ]);

        $draft = News::create([
            'title' => 'Berita Draft',
            'date' => today(),
            'content' => 'Konten',
            'status' => News::STATUS_DRAFT,
        ]);

        $scheduledFuture = News::create([
            'title' => 'Berita Terjadwal',
            'date' => today(),
            'content' => 'Konten',
            'status' => News::STATUS_PUBLISHED,
            'published_at' => now()->addDay(),
        ]);

        $publishedIds = News::query()->published()->pluck('id')->all();
        $this->assertSame([$publishedNow->id], $publishedIds);
        $this->assertSame([$draft->id], News::query()->draft()->pluck('id')->all());
        $this->assertFalse($scheduledFuture->isPublished());

        $publishedEvent = Event::create([
            'title' => 'Agenda Tayang',
            'event_date' => today()->addDay(),
            'location' => 'Aula',
            'content' => 'Detail',
            'status' => Event::STATUS_PUBLISHED,
        ]);

        Event::create([
            'title' => 'Agenda Draft',
            'event_date' => today()->addDay(),
            'location' => 'Aula',
            'content' => 'Detail',
            'status' => Event::STATUS_DRAFT,
        ]);

        $this->assertSame([$publishedEvent->id], Event::query()->published()->pluck('id')->all());
    }

    public function test_singleton_resource_disables_create_when_record_exists(): void
    {
        $this->assertTrue(BerandaResource::canCreate());

        Beranda::create([
            'judul_1' => 'Judul 1',
            'judul_2' => 'Judul 2',
            'keterangan_1' => 'K1',
            'keterangan_2' => 'K2',
            'keterangan_3' => 'K3',
            'keterangan_4' => 'K4',
            'visi_depan' => 'Visi',
            'misi_depan' => 'Misi',
            'nilai_depan' => 'Nilai',
        ]);

        $this->assertFalse(BerandaResource::canCreate());
        $this->assertContains(TimelinesRelationManager::class, ProfileResource::getRelations());
        $this->assertContains('App\Filament\Resources\Concerns\InteractsWithSingletonResource', class_uses_recursive(ProfileResource::class));
        $this->assertContains('App\Filament\Resources\Concerns\InteractsWithSingletonResource', class_uses_recursive(ContactResource::class));
        $this->assertContains('App\Filament\Resources\Concerns\InteractsWithSingletonResource', class_uses_recursive(GalleryHeroResource::class));
    }

    public function test_global_search_attributes_are_configured_on_main_resources(): void
    {
        $this->assertNotEmpty(NewsResource::getGloballySearchableAttributes());
        $this->assertNotEmpty(EventResource::getGloballySearchableAttributes());
        $this->assertNotEmpty(TeacherResource::getGloballySearchableAttributes());
        $this->assertNotEmpty(FacilityResource::getGloballySearchableAttributes());
        $this->assertNotEmpty(GalleryResource::getGloballySearchableAttributes());
    }
}
