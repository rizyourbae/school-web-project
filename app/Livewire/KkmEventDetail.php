<?php

namespace App\Livewire;

use App\Models\KkmEvent;
use App\Support\ShareLinks;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class KkmEventDetail extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->event;
    }

    #[Computed]
    public function event(): KkmEvent
    {
        return Cache::remember(
            "kkm.event.detail.{$this->slug}",
            now()->addHours(6),
            fn () => KkmEvent::query()->where('slug', $this->slug)->firstOrFail()
        );
    }

    public function render()
    {
        $event = $this->event;
        $fallback = asset('assets/img/education/events-1.webp');
        $imageUrl = filled($event->image) && Storage::disk('public')->exists($event->image)
            ? asset('storage/'.$event->image)
            : $fallback;
        $canonicalUrl = route('kkm.kegiatan.detail', $event);
        $validSchedules = collect($event->schedule ?? [])->filter(
            fn ($item): bool => filled($item['time'] ?? null) || filled($item['title_schedule'] ?? null) || filled($item['description'] ?? null)
        )->values();

        return view('livewire.kkm-event-detail', [
            'event' => $event,
            'imageUrl' => $imageUrl,
            'fallbackImageUrl' => $fallback,
            'schedules' => $validSchedules,
            'shareLinks' => ShareLinks::for($canonicalUrl, $event->title),
        ])
            ->title($event->title.' - KKM-MA Samarinda')
            ->layoutData([
                'description' => Str::of(strip_tags((string) $event->content))->squish()->limit(155, '...')->toString(),
                'ogType' => 'article',
                'ogImage' => $imageUrl,
                'canonical' => $canonicalUrl,
            ]);
    }
}
