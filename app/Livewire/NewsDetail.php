<?php

namespace App\Livewire;

use App\Models\News;
use App\Support\SeoSchema;
use App\Support\ShareLinks;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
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
            fn () => News::query()->published()->where('slug', $this->slug)->firstOrFail()
        );
    }

    #[Computed]
    public function relatedNews(): Collection
    {
        return News::query()
            ->select(['id', 'title', 'slug', 'author', 'date', 'image', 'category'])
            ->published()
            ->where('id', '!=', $this->news->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$this->news->category])
            ->latestPublished()
            ->take(4)
            ->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function categories(): array
    {
        return Cache::remember(
            'news.categories',
            now()->addHours(6),
            fn () => News::query()
                ->published()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->values()
                ->all()
        );
    }

    #[Computed]
    public function readingMinutes(): int
    {
        $wordCount = str_word_count(strip_tags((string) $this->news->content));

        return max(1, (int) ceil($wordCount / 200));
    }

    public function resolveImageUrl(?string $path): string
    {
        if (filled($path) && Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
        }

        return asset('assets/img/blog/blog-post-1.webp');
    }

    public function render()
    {
        $news = $this->news;
        $plainExcerpt = Str::of(strip_tags((string) $news->content))->squish()->limit(155, '...')->toString();
        $fallbackImageUrl = asset('assets/img/blog/blog-post-1.webp');
        $imageUrl = $this->resolveImageUrl($news->image);
        $canonicalUrl = route('berita.detail', $news);

        return view('livewire.news-detail', [
            'news' => $news,
            'imageUrl' => $imageUrl,
            'fallbackImageUrl' => $fallbackImageUrl,
            'relatedNews' => $this->relatedNews,
            'categories' => $this->categories,
            'readingMinutes' => $this->readingMinutes,
            'shareLinks' => ShareLinks::for($canonicalUrl, $news->title),
            'schemaJsonLd' => SeoSchema::newsArticle($news, $canonicalUrl, $imageUrl, $plainExcerpt),
        ])
            ->title($news->title.' - MAN 2 Samarinda')
            ->layoutData([
                'description' => $plainExcerpt !== '' ? $plainExcerpt : $news->title.' - Berita resmi MAN 2 Samarinda.',
                'ogType' => 'article',
                'ogImage' => $imageUrl,
                'ogImageAlt' => $news->title,
                'canonical' => $canonicalUrl,
                'publishedTime' => ($news->published_at ?? $news->date)?->toIso8601String(),
                'articleSection' => $news->category,
            ]);
    }
}
