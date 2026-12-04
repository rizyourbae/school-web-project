<?php

namespace App\Livewire;

use App\Models\Leader;
use App\Models\Profile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ShowAbout extends Component
{
    #[Computed]
    public function profile(): ?Profile
    {
        return Cache::remember(
            'about.profile',
            now()->addHours(6),
            fn () => Profile::with('timelines')->first()
        );
    }

    #[Computed]
    public function timelines(): Collection
    {
        return $this->profile?->timelines ?? collect();
    }

    #[Computed]
    public function leaders(): Collection
    {
        return Cache::remember(
            'about.leaders',
            now()->addHours(6),
            fn () => Leader::query()->orderBy('nama')->get()
        );
    }

    public function render()
    {
        return view('livewire.show-about', [
            'profile' => $this->profile,
            'timelines' => $this->timelines,
            'leaders' => $this->leaders,
        ])->title('Profil MAN 2 Samarinda');
    }
}
