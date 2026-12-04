<?php

namespace App\Livewire;

use App\Models\Gallery;
use App\Models\GalleryHero;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ShowGalery extends Component
{
    use WithPagination;

    public int $perPage = 5;

    #[Computed]
    public function hero(): ?GalleryHero
    {
        return Cache::remember(
            'gallery.hero',
            now()->addHours(6),
            fn () => GalleryHero::query()->first()
        );
    }

    public function render()
    {
        $galleries = Gallery::query()
            ->orderByDesc('id')
            ->paginate($this->perPage);

        return view('livewire.show-galery', [
            'galleries' => $galleries,
            'hero' => $this->hero,
        ])->title('Galeri - MAN 2 Samarinda');
    }
}
