<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\News;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class HasUniqueSlugTest extends TestCase
{
    use DatabaseTransactions;

    public function test_it_generates_unique_non_numeric_slugs_for_news_and_events(): void
    {
        $numericSlug = News::generateUniqueSlug('2026', null, 'berita');
        $this->assertSame('berita-2026', $numericSlug);
        $this->assertFalse(ctype_digit($numericSlug));

        $firstNews = News::create([
            'title' => 'Pengumuman Kelulusan Siswa 2026',
            'category' => 'Akademik',
            'content' => '<p>Konten pengujian kelulusan siswa.</p>',
            'date' => '2026-05-01',
            'author' => 'Admin',
        ]);

        $secondNews = News::create([
            'title' => 'Pengumuman Kelulusan Siswa 2026',
            'category' => 'Akademik',
            'content' => '<p>Konten pengujian kedua.</p>',
            'date' => '2026-05-02',
            'author' => 'Admin',
        ]);

        $this->assertSame('pengumuman-kelulusan-siswa-2026', $firstNews->slug);
        $this->assertSame('pengumuman-kelulusan-siswa-2026-2', $secondNews->slug);

        $event = Event::create([
            'title' => '2026',
            'content' => '<p>Agenda pengujian.</p>',
            'event_date' => '2026-06-10',
            'event_time' => '08:00 WITA',
            'location' => 'Aula MAN 2',
        ]);

        $this->assertSame('kegiatan-2026', $event->slug);
    }
}
