<?php

namespace App\Livewire;

use App\Models\News;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNews extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $q = '';

    #[Computed]
    public function heroNews(): Collection
    {
        return Cache::remember(
            'news.hero',
            now()->addHours(6),
            fn () => News::query()
                ->select(['id', 'title', 'slug', 'author', 'date', 'image', 'category', 'content'])
                ->published()
                ->latestPublished()
                ->take(5)
                ->get()
        );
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

    public function updatedQ(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $category): void
    {
        $this->category = $this->category === $category ? '' : $category;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->category = '';
        $this->q = '';
        $this->resetPage();
    }

    public function render()
    {
        $searchTerm = trim($this->q);
        $hasActiveFilter = $this->category !== '' || $searchTerm !== '';

        $query = News::query()
            ->select(['id', 'title', 'slug', 'author', 'date', 'image', 'category'])
            ->published()
            ->latestPublished();

        if ($this->category !== '') {
            $query->where('category', $this->category);
        }

        if ($searchTerm !== '') {
            $query->where(function ($subQuery) use ($searchTerm): void {
                $subQuery->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('author', 'like', "%{$searchTerm}%")
                    ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        $newsGrid = $query->paginate(6);

        return view('livewire.show-news', [
            'heroNews' => $this->heroNews,
            'newsGrid' => $newsGrid,
            'categories' => $this->categories,
            'hasActiveFilter' => $hasActiveFilter,
        ])->title('Berita - MAN 2 Samarinda');
    }
}
