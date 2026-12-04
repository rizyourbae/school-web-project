<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\News;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    #[DataProvider('staticPublicRoutesProvider')]
    public function test_static_public_routes_return_successful_response(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertStatus(200);
    }

    public static function staticPublicRoutesProvider(): array
    {
        return [
            'home' => ['/'],
            'about' => ['/profilmandua'],
            'news index' => ['/berita'],
            'event index' => ['/informasi'],
            'contact' => ['/kontak'],
            'staff' => ['/guru-staff'],
            'facilities' => ['/fasilitas-madrasah'],
            'gallery' => ['/galeri'],
        ];
    }

    public function test_news_detail_uses_slug_renders_og_meta_and_redirects_legacy_numeric_id(): void
    {
        $news = News::query()->first();

        if ($news !== null) {
            $slugUrl = route('berita.detail', $news);

            $this->assertNotEmpty($news->slug);
            $this->assertFalse(ctype_digit($news->slug));
            $this->assertStringEndsWith('/berita/'.$news->slug, $slugUrl);

            $this->get($slugUrl)
                ->assertStatus(200)
                ->assertSee('<meta property="og:type" content="article">', false)
                ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
                ->assertSee('<link rel="canonical" href="'.e($slugUrl).'">', false)
                ->assertSee(urlencode($slugUrl), false);

            $this->get('/berita/'.$news->id)
                ->assertStatus(301)
                ->assertRedirect($slugUrl);
        }

        $this->get('/berita/999999999')->assertStatus(404);
        $this->get('/berita/berita-yang-tidak-tersedia-xyz')->assertStatus(404);
    }

    public function test_event_detail_uses_slug_renders_og_meta_and_redirects_legacy_numeric_id(): void
    {
        $event = Event::query()->first();

        if ($event !== null) {
            $slugUrl = route('informasi.detail', $event);

            $this->assertNotEmpty($event->slug);
            $this->assertFalse(ctype_digit($event->slug));
            $this->assertStringEndsWith('/informasi/'.$event->slug, $slugUrl);

            $this->get($slugUrl)
                ->assertStatus(200)
                ->assertSee('<meta property="og:type" content="article">', false)
                ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
                ->assertSee('<link rel="canonical" href="'.e($slugUrl).'">', false)
                ->assertSee(urlencode($slugUrl), false);

            $this->get('/informasi/'.$event->id)
                ->assertStatus(301)
                ->assertRedirect($slugUrl);
        }

        $this->get('/informasi/999999999')->assertStatus(404);
        $this->get('/informasi/kegiatan-yang-tidak-tersedia-xyz')->assertStatus(404);
    }

    public function test_admin_panel_redirects_guest_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_login_renders_custom_auth_ui_enhancer_view(): void
    {
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('CMS WEB MAN 2')
            ->assertSee('custom-auth-wrapper');
    }
}
