<?php

namespace Tests\Feature;

use App\Livewire\ShowSearch;
use App\Models\ActivityLog;
use App\Models\Beranda;
use App\Models\Event;
use App\Models\Facility;
use App\Models\News;
use App\Models\Teacher;
use App\Models\User;
use App\Services\IcsCalendarGenerator;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class PhaseThreeFeaturesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        Artisan::call('migrate', ['--force' => true]);
        Cache::flush();
    }

    public function test_user_panel_access_and_role_policies_are_enforced(): void
    {
        $panel = Filament::getDefaultPanel();

        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);
        $editor = User::factory()->create([
            'role' => User::ROLE_EDITOR_HUMAS,
            'is_active' => true,
        ]);
        $operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR_DATA,
            'is_active' => true,
        ]);
        $inactive = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => false,
        ]);

        $this->assertTrue($superAdmin->canAccessPanel($panel));
        $this->assertTrue($editor->canAccessPanel($panel));
        $this->assertTrue($operator->canAccessPanel($panel));
        $this->assertFalse($inactive->canAccessPanel($panel));

        $this->assertTrue($superAdmin->can('viewAny', User::class));
        $this->assertFalse($editor->can('viewAny', User::class));
        $this->assertTrue($editor->can('create', News::class));
        $this->assertFalse($editor->can('viewAny', Beranda::class));
        $this->assertTrue($operator->can('create', Teacher::class));
        $this->assertFalse($operator->can('create', News::class));
    }

    public function test_activity_log_records_authenticated_changes(): void
    {
        $admin = User::factory()->create([
            'name' => 'Operator Humas',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->actingAs($admin);

        $news = News::create([
            'title' => 'Prestasi OSN Nasional',
            'date' => today(),
            'category' => 'Prestasi',
            'content' => 'Konten prestasi.',
        ]);

        $news->update(['title' => 'Prestasi OSN Nasional 2026']);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'user_name' => 'Operator Humas',
            'action' => 'created',
            'subject_type' => 'News',
            'subject_id' => $news->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'updated',
            'subject_type' => 'News',
            'subject_id' => $news->id,
        ]);

        $this->assertGreaterThanOrEqual(2, ActivityLog::query()->count());
    }

    public function test_sitemap_xml_lists_only_published_news_and_events(): void
    {
        $publishedNews = News::create([
            'title' => 'Berita Tayang Sitemap',
            'date' => today(),
            'category' => 'Akademik',
            'status' => News::STATUS_PUBLISHED,
            'content' => 'Konten',
        ]);

        News::create([
            'title' => 'Berita Draft Rahasia',
            'date' => today(),
            'category' => 'Akademik',
            'status' => News::STATUS_DRAFT,
            'content' => 'Draft',
        ]);

        $publishedEvent = Event::create([
            'title' => 'Agenda Sitemap',
            'event_date' => today()->addDays(2),
            'location' => 'Aula',
            'status' => Event::STATUS_PUBLISHED,
            'content' => 'Detail',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee($publishedNews->slug, false);
        $response->assertSee($publishedEvent->slug, false);
        $response->assertDontSee('berita-draft-rahasia', false);
    }

    public function test_global_search_returns_matching_public_records(): void
    {
        News::create([
            'title' => 'Olimpiade Matematika Samarinda',
            'date' => today(),
            'category' => 'Prestasi',
            'status' => News::STATUS_PUBLISHED,
            'content' => 'Detail',
        ]);

        Event::create([
            'title' => 'Workshop Olimpiade Sains',
            'event_date' => today()->addDay(),
            'location' => 'Lab Komputer',
            'status' => Event::STATUS_PUBLISHED,
            'content' => 'Detail',
        ]);

        Teacher::create([
            'name' => 'Pembina Olimpiade',
            'position' => 'Guru Matematika',
            'subject' => 'Matematika',
            'category' => 'Guru',
        ]);

        Facility::create([
            'name' => 'Ruang Olimpiade Sains',
            'category' => 'Akademik',
            'description' => 'Ruang pembinaan siswa',
        ]);

        $this->get('/cari?q=Olimpiade')
            ->assertStatus(200)
            ->assertSee('Olimpiade Matematika Samarinda')
            ->assertSee('Workshop Olimpiade Sains')
            ->assertSee('Pembina Olimpiade')
            ->assertSee('Ruang Olimpiade Sains');

        Livewire::test(ShowSearch::class)
            ->set('q', 'Olimpiade')
            ->call('setType', 'berita')
            ->assertSee('Olimpiade Matematika Samarinda');
    }

    public function test_event_ics_download_and_custom_404_page(): void
    {
        $event = Event::create([
            'title' => 'Upacara Hari Amal Bakti',
            'event_date' => today()->addDays(5),
            'event_time' => '07.30 - 09.30 WITA',
            'location' => 'Lapangan Utama MAN 2',
            'status' => Event::STATUS_PUBLISHED,
            'content' => 'Peringatan Hari Amal Bakti Kemenag.',
        ]);

        $ics = app(IcsCalendarGenerator::class)->generate($event);
        $this->assertStringContainsString('BEGIN:VCALENDAR', $ics);
        $this->assertStringContainsString('TZID=Asia/Makassar', $ics);
        $this->assertStringContainsString('SUMMARY:Upacara Hari Amal Bakti', $ics);

        $this->get(route('informasi.ics', $event->slug))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/calendar; charset=UTF-8')
            ->assertSee('BEGIN:VEVENT', false);

        $this->get('/halaman-yang-pasti-tidak-ada')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_news_detail_renders_json_ld_schema_sidebar_and_image_fallback(): void
    {
        $main = News::create([
            'title' => 'MAN 2 Samarinda Sabet Dua Perunggu OMI Nasional',
            'author' => 'Evi Gustiana',
            'date' => today(),
            'category' => 'Prestasi',
            'image' => 'uploads/berita/missing-file.webp',
            'status' => News::STATUS_PUBLISHED,
            'content' => '<p>Dua siswa MAN 2 Samarinda kembali mengharumkan nama madrasah.</p>',
        ]);

        News::create([
            'title' => 'Berita Terkait Lainnya',
            'date' => today()->subDay(),
            'category' => 'Prestasi',
            'status' => News::STATUS_PUBLISHED,
            'content' => '<p>Konten berita terkait.</p>',
        ]);

        $this->get(route('berita.detail', $main))
            ->assertStatus(200)
            ->assertSee('"@type":"NewsArticle"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('blog-post-1.webp', false)
            ->assertSee('Berita Lainnya')
            ->assertSee('Kategori Berita')
            ->assertSee('Berita Terkait Lainnya');
    }
}
