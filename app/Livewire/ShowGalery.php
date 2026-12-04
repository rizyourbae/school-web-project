<?php

namespace App\Livewire;

use App\Models\Gallery;
use App\Models\GalleryHero;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ShowGalery extends Component
{
    use WithPagination;

    public int $perPage = 6;

    #[Url(except: '')]
    public string $category = '';

    #[Computed]
    public function hero(): ?GalleryHero
    {
        return Cache::remember(
            'gallery.hero',
            now()->addHours(6),
            fn () => GalleryHero::query()->first()
        );
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function categories(): array
    {
        return Cache::remember(
            'gallery.categories',
            now()->addHours(6),
            fn () => Gallery::query()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->values()
                ->all()
        );
    }

    public function selectCategory(string $category): void
    {
        $this->category = $this->category === $category ? '' : $category;
        $this->resetPage();
    }

    public function render()
    {
        $query = Gallery::query()->orderByDesc('id');

        if ($this->category !== '') {
            $query->where('category', $this->category);
        }

        $galleries = $query->paginate($this->perPage);

        return view('livewire.show-galery', [
            'galleries' => $galleries,
            'hero' => $this->hero,
            'categories' => $this->categories,
        ])->title('Galeri - MAN 2 Samarinda');
    }
}
