<?php

namespace App\Livewire;

use App\Models\News;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNews extends Component
{
    use WithPagination;

    #[Computed]
    public function heroNews(): Collection
    {
        return Cache::remember(
            'news.hero',
            now()->addHours(6),
            fn () => News::query()
                ->select(['id', 'title', 'author', 'date', 'image', 'category', 'content'])
                ->latestPublished()
                ->take(5)
                ->get()
        );
    }

    public function render()
    {
        $newsGrid = News::query()
            ->select(['id', 'title', 'author', 'date', 'image', 'category'])
            ->latestPublished()
            ->paginate(6);

        return view('livewire.show-news', [
            'heroNews' => $this->heroNews,
            'newsGrid' => $newsGrid,
        ])->title('Berita - MAN 2 Samarinda');
    }
}
