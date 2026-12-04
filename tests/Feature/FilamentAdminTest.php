<?php

namespace Tests\Feature;

use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\ActivityLogResource;
use App\Filament\Resources\BerandaResource;
use App\Filament\Resources\DownloadResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\ExtracurricularResource;
use App\Filament\Resources\FacilityResource;
use App\Filament\Resources\GalleryResource;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\NewsResource\Pages\CreateNews;
use App\Filament\Resources\TeacherResource;
use App\Filament\Resources\UserResource;
use App\Filament\Widgets\MadrasahStatsOverview;
use App\Models\Achievement;
use App\Models\Beranda;
use App\Models\Download;
use App\Models\Extracurricular;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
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

    public function test_super_admin_can_access_dashboard_and_main_resources(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $this->actingAs($admin);

        $this->get('/admin')->assertStatus(200);
        Livewire::test(MadrasahStatsOverview::class)->assertSee('Berita Terbit');

        foreach ([
            NewsResource::getUrl('index'),
            NewsResource::getUrl('create'),
            EventResource::getUrl('index'),
            EventResource::getUrl('create'),
            TeacherResource::getUrl('index'),
            FacilityResource::getUrl('index'),
            GalleryResource::getUrl('index'),
            ExtracurricularResource::getUrl('index'),
            AchievementResource::getUrl('index'),
            DownloadResource::getUrl('index'),
            UserResource::getUrl('index'),
            ActivityLogResource::getUrl('index'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_editor_humas_respects_role_permissions(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR_HUMAS]);

        $this->actingAs($editor);

        $this->get(NewsResource::getUrl('index'))->assertStatus(200);
        $this->get(EventResource::getUrl('index'))->assertStatus(200);
        $this->get(DownloadResource::getUrl('index'))->assertStatus(200);

        $this->get(UserResource::getUrl('index'))->assertStatus(403);
        $this->get(BerandaResource::getUrl('index'))->assertStatus(403);
        $this->get(ActivityLogResource::getUrl('index'))->assertStatus(403);
    }

    public function test_creating_news_via_filament_generates_slug_clears_cache_and_cleans_media(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/berita/sample.webp', 'bytes');

        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $this->actingAs($admin);

        Cache::put('home.recent_news', 'stale-cache', now()->addHour());
        Cache::put('sitemap.xml', 'stale-sitemap', now()->addHour());

        Livewire::test(CreateNews::class)
            ->fillForm([
                'title' => 'Juara Olimpiade Madrasah Kalimantan',
                'date' => today()->toDateString(),
                'category' => 'Prestasi',
                'status' => News::STATUS_PUBLISHED,
                'content' => '<p>Selamat kepada siswa berprestasi.</p>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $news = News::query()->firstOrFail();
        $this->assertSame('juara-olimpiade-madrasah-kalimantan', $news->slug);
        $this->assertFalse(Cache::has('home.recent_news'));
        $this->assertFalse(Cache::has('sitemap.xml'));

        $news->update(['image' => 'uploads/berita/sample.webp']);
        $news->delete();
        Storage::disk('public')->assertMissing('uploads/berita/sample.webp');
    }

    public function test_phase_four_public_pages_announcement_and_download_counter(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/downloads/brosur-spmb.pdf', 'pdf-content');

        Beranda::create([
            'judul_1' => 'Madrasah Unggulan',
            'judul_2' => 'Berprestasi & Islami',
            'keterangan_1' => 'Akreditasi A',
            'keterangan_2' => 'MAN PK',
            'keterangan_3' => 'Prestasi Nasional',
            'keterangan_4' => 'Fasilitas Lengkap',
            'visi_depan' => 'Visi',
            'misi_depan' => 'Misi',
            'nilai_depan' => 'Nilai',
            'announcement_active' => true,
            'announcement_title' => 'Info SPMB 2026',
            'announcement_text' => 'Pendaftaran gelombang 1 telah dibuka.',
            'announcement_url' => '/spmb',
            'announcement_label' => 'Lihat Panduan',
        ]);

        Extracurricular::create([
            'name' => 'KIR Sains MAN 2',
            'category' => 'Akademik & Sains',
            'coach' => 'Pembina Riset',
            'schedule' => 'Sabtu 14.00 WITA',
            'is_active' => true,
        ]);

        Achievement::create([
            'title' => 'Medali Emas KSM Fisika',
            'student_name' => 'Ahmad Fauzan',
            'level' => 'Nasional',
            'rank' => 'Juara 1',
            'year' => 2026,
        ]);

        $download = Download::create([
            'title' => 'Brosur SPMB 2026',
            'category' => 'Brosur SPMB',
            'file_path' => 'uploads/downloads/brosur-spmb.pdf',
            'file_size' => 1024,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Info SPMB 2026')
            ->assertSee('Portal Layanan Digital');

        $this->get('/ekstrakurikuler')
            ->assertStatus(200)
            ->assertSee('KIR Sains MAN 2')
            ->assertSee('Medali Emas KSM Fisika');

        $this->get('/unduhan')
            ->assertStatus(200)
            ->assertSee('Brosur SPMB 2026');

        $this->get('/spmb')
            ->assertStatus(200)
            ->assertSee('MAN Program Keagamaan (MAN PK)')
            ->assertSee('Brosur SPMB 2026');

        $this->get(route('unduhan.file', $download))
            ->assertStatus(200)
            ->assertDownload('brosur-spmb-2026.pdf');

        $this->assertSame(1, $download->fresh()->download_count);
    }
}
