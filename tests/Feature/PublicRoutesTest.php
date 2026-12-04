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

    public function test_news_detail_route_works_when_record_exists_and_returns_404_when_missing(): void
    {
        $news = News::query()->first();

        if ($news !== null) {
            $this->get(route('berita.detail', $news->id))->assertStatus(200);
        }

        $this->get('/berita/999999999')->assertStatus(404);
    }

    public function test_event_detail_route_works_when_record_exists_and_returns_404_when_missing(): void
    {
        $event = Event::query()->first();

        if ($event !== null) {
            $this->get(route('informasi.detail', $event->id))->assertStatus(200);
        }

        $this->get('/informasi/999999999')->assertStatus(404);
    }

    public function test_admin_panel_redirects_guest_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }
}
