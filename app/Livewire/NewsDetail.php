<?php

namespace App\Livewire;

use App\Models\News;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class NewsDetail extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->news;
    }

    #[Computed]
    public function news(): News
    {
        return Cache::remember(
            "news.detail.slug.{$this->slug}",
            now()->addHours(6),
            fn () => News::query()->where('slug', $this->slug)->firstOrFail()
        );
    }

    #[Computed]
    public function relatedNews(): Collection
    {
        return News::query()
            ->select(['id', 'title', 'slug', 'author', 'date', 'image', 'category'])
            ->where('id', '!=', $this->news->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$this->news->category])
            ->latestPublished()
            ->take(3)
            ->get();
    }

    #[Computed]
    public function readingMinutes(): int
    {
        $wordCount = str_word_count(strip_tags((string) $this->news->content));

        return max(1, (int) ceil($wordCount / 200));
    }

    public function render()
    {
        $news = $this->news;
        $plainExcerpt = Str::of(strip_tags((string) $news->content))->squish()->limit(155, '...')->toString();
        $ogImage = $news->image
            ? asset('storage/'.$news->image)
            : asset('assets/img/blog/blog-post-1.webp');

        return view('livewire.news-detail', [
            'news' => $news,
            'relatedNews' => $this->relatedNews,
            'readingMinutes' => $this->readingMinutes,
        ])
            ->title($news->title.' - MAN 2 Samarinda')
            ->layoutData([
                'description' => $plainExcerpt !== '' ? $plainExcerpt : $news->title.' - Berita resmi MAN 2 Samarinda.',
                'ogType' => 'article',
                'ogImage' => $ogImage,
                'ogImageAlt' => $news->title,
                'canonical' => route('berita.detail', $news),
                'publishedTime' => $news->date?->toIso8601String(),
                'articleSection' => $news->category,
            ]);
    }
}
