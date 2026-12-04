<?php

namespace App\Livewire;

use App\Models\News;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class NewsDetail extends Component
{
    #[Locked]
    public int $newsId;

    public function mount(int $id): void
    {
        $this->newsId = $id;
        $this->news;
    }

    #[Computed]
    public function news(): News
    {
        return Cache::remember(
            "news.detail.{$this->newsId}",
            now()->addHours(6),
            fn () => News::query()->findOrFail($this->newsId)
        );
    }

    #[Computed]
    public function relatedNews(): Collection
    {
        return News::query()
            ->select(['id', 'title', 'author', 'date', 'image', 'category'])
            ->where('id', '!=', $this->newsId)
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
        return view('livewire.news-detail', [
            'news' => $this->news,
            'relatedNews' => $this->relatedNews,
            'readingMinutes' => $this->readingMinutes,
        ])->title($this->news->title.' - MAN 2 Samarinda');
    }
}
