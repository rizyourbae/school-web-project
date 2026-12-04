<?php

namespace App\Livewire;

use App\Models\Achievement;
use App\Models\Extracurricular;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class ShowExtracurricular extends Component
{
    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $level = '';

    #[Computed]
    public function extracurriculars(): Collection
    {
        return Cache::remember(
            'extracurriculars.active',
            now()->addHours(6),
            fn () => Extracurricular::query()
                ->active()
                ->ordered()
                ->get()
        );
    }

    #[Computed]
    public function achievements(): Collection
    {
        return Cache::remember(
            'achievements.latest',
            now()->addHours(6),
            fn () => Achievement::query()
                ->latestFirst()
                ->get()
        );
    }

    public function selectCategory(string $category): void
    {
        $this->category = $this->category === $category ? '' : $category;
    }

    public function selectLevel(string $level): void
    {
        $this->level = $this->level === $level ? '' : $level;
    }

    public function render()
    {
        $allClubs = $this->extracurriculars;
        $categories = $allClubs->pluck('category')->filter()->unique()->values();
        $filteredClubs = $this->category !== ''
            ? $allClubs->where('category', $this->category)->values()
            : $allClubs;

        $allAchievements = $this->achievements;
        $levels = $allAchievements->pluck('level')->filter()->unique()->values();
        $filteredAchievements = $this->level !== ''
            ? $allAchievements->where('level', $this->level)->values()
            : $allAchievements;

        return view('livewire.show-extracurricular', [
            'clubs' => $filteredClubs,
            'categories' => $categories,
            'achievements' => $filteredAchievements,
            'levels' => $levels,
        ])->title('Ekstrakurikuler & Prestasi - MAN 2 Samarinda');
    }
}
