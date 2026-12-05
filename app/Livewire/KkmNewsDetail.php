<?php

namespace App\Livewire;

use App\Models\KkmNews;
use App\Support\ShareLinks;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class KkmNewsDetail extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->news;
    }

    #[Computed]
    public function news(): KkmNews
    {
        return Cache::remember(
            "kkm.news.detail.{$this->slug}",
            now()->addHours(6),
            fn () => KkmNews::query()->where('slug', $this->slug)->firstOrFail()
        );
    }

    public function render()
    {
        $news = $this->news;
        $fallback = asset('assets/img/blog/blog-post-1.webp');
        $imageUrl = filled($news->image) && Storage::disk('public')->exists($news->image)
            ? asset('storage/'.$news->image)
            : $fallback;
        $canonicalUrl = route('kkm.berita.detail', $news);

        return view('livewire.kkm-news-detail', [
            'news' => $news,
            'imageUrl' => $imageUrl,
            'fallbackImageUrl' => $fallback,
            'shareLinks' => ShareLinks::for($canonicalUrl, $news->title),
        ])
            ->title($news->title.' - KKM-MA Samarinda')
            ->layoutData([
                'description' => Str::of(strip_tags((string) $news->content))->squish()->limit(155, '...')->toString(),
                'ogType' => 'article',
                'ogImage' => $imageUrl,
                'canonical' => $canonicalUrl,
            ]);
    }
}
