<?php

namespace App\Livewire;

use App\Models\News;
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

    public function render()
    {
        return view('livewire.news-detail', [
            'news' => $this->news,
        ])->title($this->news->title.' - MAN 2 Samarinda');
    }
}
