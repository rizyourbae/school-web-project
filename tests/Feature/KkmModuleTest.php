<?php

namespace Tests\Feature;

use App\Filament\Resources\KkmEventResource;
use App\Filament\Resources\KkmLeaderResource;
use App\Filament\Resources\KkmNewsResource;
use App\Filament\Resources\KkmProfileResource;
use App\Livewire\ShowKkmPortal;
use App\Models\KkmEvent;
use App\Models\KkmLeader;
use App\Models\KkmNews;
use App\Models\KkmProfile;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class KkmModuleTest extends TestCase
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

    public function test_super_admin_can_access_kkm_filament_resources(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $this->actingAs($admin);

        foreach ([
            KkmProfileResource::getUrl('index'),
            KkmLeaderResource::getUrl('index'),
            KkmNewsResource::getUrl('index'),
            KkmEventResource::getUrl('index'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_kkm_portal_livewire_and_detail_pages_render_and_filter_cleanly(): void
    {
        $profile = KkmProfile::create([
            'sambutan' => '<p>Wadah koordinasi Madrasah Aliyah Kota Samarinda.</p>',
            'visi' => '<p>Kolaboratif, unggul, dan inovatif.</p>',
            'misi' => '<p>Penguatan sinergi antar-madrasah.</p>',
            'gambar_sejarah' => 'kkm-profiles/infografis.webp',
            'show_sambutan' => true,
            'show_visi_misi' => true,
            'show_sejarah' => true,
            'show_pimpinan' => true,
        ]);

        $profile->timelines()->create([
            'tahun' => '2026',
            'deskripsi' => 'Peluncuran portal informasi terpadu KKM-MA Kota Samarinda.',
        ]);

        KkmLeader::create([
            'nama' => 'Sapini, S. Pd., M. Pd',
            'jabatan' => 'Ketua KKM-MA',
        ]);

        $kkmEvent = KkmEvent::create([
            'title' => 'Review Kurikulum Madrasah Aliyah se-Kota Samarinda',
            'content' => '<p>Evaluasi kurikulum bersama kepala madrasah.</p>',
            'event_date' => today()->addDays(3),
            'event_time' => '08.00 WITA',
            'location' => 'Lab Agama MAN 2 Samarinda',
        ]);

        $kkmNews = KkmNews::create([
            'title' => 'Rapat Koordinasi KKM-MA Semester Genap',
            'author' => 'Humas KKM-MA',
            'category' => 'Kegiatan',
            'content' => '<p>Pembahasan program kerja bersama.</p>',
            'date' => today(),
        ]);

        $this->get(route('kkm.index'))
            ->assertStatus(200)
            ->assertSee('KKM-MA Kota Samarinda')
            ->assertSee('Sapini, S. Pd., M. Pd')
            ->assertSee('Review Kurikulum Madrasah Aliyah se-Kota Samarinda')
            ->assertSee('Rapat Koordinasi KKM-MA Semester Genap');

        Livewire::test(ShowKkmPortal::class)
            ->call('setTab', 'kegiatan')
            ->assertSee('Review Kurikulum Madrasah Aliyah se-Kota Samarinda')
            ->call('setTab', 'berita')
            ->assertSee('Rapat Koordinasi KKM-MA Semester Genap')
            ->set('q', 'Kurikulum')
            ->call('setTab', 'semua')
            ->assertSee('Review Kurikulum Madrasah Aliyah se-Kota Samarinda')
            ->assertDontSee('Rapat Koordinasi KKM-MA Semester Genap');

        $this->get(route('kkm.kegiatan.detail', $kkmEvent))
            ->assertStatus(200)
            ->assertSee('Review Kurikulum Madrasah Aliyah se-Kota Samarinda')
            ->assertSee('Lab Agama MAN 2 Samarinda');

        $this->get(route('kkm.berita.detail', $kkmNews))
            ->assertStatus(200)
            ->assertSee('Rapat Koordinasi KKM-MA Semester Genap');
    }
}
