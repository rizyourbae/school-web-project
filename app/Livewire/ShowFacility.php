<?php

namespace App\Livewire;

use App\Models\Facility;
use App\Models\FacilityStat;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ShowFacility extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    #[Computed]
    public function stats(): Collection
    {
        return Cache::remember(
            'facility.stats',
            now()->addHours(6),
            fn () => FacilityStat::query()->get()
        );
    }

    #[Computed]
    public function mainFacility(): ?Facility
    {
        return Cache::remember(
            'facility.main',
            now()->addHours(6),
            fn () => Facility::query()->featuredType('introduction')->first()
        );
    }

    #[Computed]
    public function accentFacility(): ?Facility
    {
        return Cache::remember(
            'facility.accent',
            now()->addHours(6),
            fn () => Facility::query()->featuredType('accent')->first()
        );
    }

    public function render()
    {
        $galleryFacilities = Facility::query()
            ->featuredType('gallery')
            ->paginate(5);

        return view('livewire.show-facility', [
            'stats' => $this->stats,
            'mainFacility' => $this->mainFacility,
            'accentFacility' => $this->accentFacility,
            'galleryFacilities' => $galleryFacilities,
        ])->title('Fasilitas Madrasah - MAN 2 Samarinda');
    }
}
