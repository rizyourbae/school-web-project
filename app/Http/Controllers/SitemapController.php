<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\News;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function (): string {
            $urls = collect([
                ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0', 'lastmod' => null],
                ['loc' => route('tentang'), 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => null],
                ['loc' => route('berita'), 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => null],
                ['loc' => route('informasi'), 'changefreq' => 'daily', 'priority' => '0.9', 'lastmod' => null],
                ['loc' => route('staff'), 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => null],
                ['loc' => route('fasilitas'), 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => null],
                ['loc' => route('galeri'), 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => null],
                ['loc' => route('ekstrakurikuler'), 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => null],
                ['loc' => route('unduhan'), 'changefreq' => 'weekly', 'priority' => '0.7', 'lastmod' => null],
                ['loc' => route('spmb'), 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => null],
                ['loc' => route('kkm.index'), 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => null],
                ['loc' => route('kontak'), 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => null],
                ['loc' => route('cari'), 'changefreq' => 'weekly', 'priority' => '0.5', 'lastmod' => null],
            ]);

            News::query()
                ->select(['id', 'slug', 'updated_at', 'date'])
                ->published()
                ->latestPublished()
                ->each(function (News $news) use ($urls): void {
                    $urls->push([
                        'loc' => route('berita.detail', $news),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'lastmod' => ($news->updated_at ?? $news->date)?->toAtomString(),
                    ]);
                });

            Event::query()
                ->select(['id', 'slug', 'updated_at', 'event_date'])
                ->published()
                ->latestFirst()
                ->each(function (Event $event) use ($urls): void {
                    $urls->push([
                        'loc' => route('informasi.detail', $event),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'lastmod' => ($event->updated_at ?? $event->event_date)?->toAtomString(),
                    ]);
                });

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
