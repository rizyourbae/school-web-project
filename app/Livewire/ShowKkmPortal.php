<?php

namespace App\Livewire;

use App\Models\KkmEvent;
use App\Models\KkmLeader;
use App\Models\KkmNews;
use App\Models\KkmProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class ShowKkmPortal extends Component
{
    #[Url(except: 'semua')]
    public string $activeTab = 'semua';

    #[Url(except: '')]
    public string $q = '';

    #[Computed]
    public function profile(): ?KkmProfile
    {
        return Cache::remember(
            'kkm.profile',
            now()->addHours(6),
            fn () => KkmProfile::query()->with('timelines')->first()
        );
    }

    #[Computed]
    public function leaders(): Collection
    {
        return Cache::remember(
            'kkm.leaders',
            now()->addHours(6),
            fn () => KkmLeader::query()->orderBy('id')->get()
        );
    }

    #[Computed]
    public function events(): Collection
    {
        return Cache::remember(
            'kkm.events.latest',
            now()->addHours(6),
            fn () => KkmEvent::query()->latestFirst()->get()
        );
    }

    #[Computed]
    public function newsList(): Collection
    {
        return Cache::remember(
            'kkm.news.latest',
            now()->addHours(6),
            fn () => KkmNews::query()->latestPublished()->get()
        );
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['semua', 'kegiatan', 'berita'], true) ? $tab : 'semua';
    }

    public function clearSearch(): void
    {
        $this->q = '';
        $this->activeTab = 'semua';
    }

    public function resolveImageUrl(?string $path, string $fallback): string
    {
        if (filled($path) && Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
        }

        return asset($fallback);
    }

    public function render()
    {
        $term = mb_strtolower(trim($this->q));

        $filteredEvents = $term === ''
            ? $this->events
            : $this->events->filter(fn (KkmEvent $e): bool => str_contains(mb_strtolower($e->title.' '.$e->location), $term))->values();

        $filteredNews = $term === ''
            ? $this->newsList
            : $this->newsList->filter(fn (KkmNews $n): bool => str_contains(mb_strtolower($n->title.' '.$n->category.' '.$n->author), $term))->values();

        return view('livewire.show-kkm-portal', [
            'profile' => $this->profile,
            'leaders' => $this->leaders,
            'events' => $filteredEvents,
            'newsList' => $filteredNews,
            'totalEvents' => $this->events->count(),
            'totalNews' => $this->newsList->count(),
        ])->title('KKM-MA Kota Samarinda - MAN 2 Samarinda');
    }
}
