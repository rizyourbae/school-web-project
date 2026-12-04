<?php

namespace App\Livewire;

use App\Models\Event;
use App\Support\ShareLinks;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class EventDetail extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->event;
    }

    #[Computed]
    public function event(): Event
    {
        return Cache::remember(
            "event.detail.slug.{$this->slug}",
            now()->addHours(6),
            fn () => Event::query()->published()->where('slug', $this->slug)->firstOrFail()
        );
    }

    #[Computed]
    public function latestEvents(): Collection
    {
        return Event::query()
            ->select(['id', 'title', 'slug', 'event_date', 'location'])
            ->published()
            ->where('id', '!=', $this->event->id)
            ->latestFirst()
            ->limit(3)
            ->get();
    }

    public function render()
    {
        $event = $this->event;
        $dateLabel = $event->event_date
            ? Carbon::parse($event->event_date)->translatedFormat('d F Y')
            : '';
        $excerpt = Str::of(strip_tags((string) $event->content))->squish()->limit(130, '...')->toString();
        $description = trim(collect([$dateLabel, $event->location, $excerpt])->filter()->implode(' • '));
        $ogImage = $event->image
            ? asset('storage/'.$event->image)
            : asset('assets/img/education/events-1.webp');

        $canonicalUrl = route('informasi.detail', $event);

        return view('livewire.event-detail', [
            'event' => $event,
            'latestEvents' => $this->latestEvents,
            'shareLinks' => ShareLinks::for($canonicalUrl, $event->title),
        ])
            ->title($event->title.' - MAN 2 Samarinda')
            ->layoutData([
                'description' => $description !== '' ? $description : $event->title.' - Agenda kegiatan MAN 2 Samarinda.',
                'ogType' => 'article',
                'ogImage' => $ogImage,
                'ogImageAlt' => $event->title,
                'canonical' => $canonicalUrl,
                'publishedTime' => $event->event_date?->toIso8601String(),
                'articleSection' => 'Kegiatan Madrasah',
            ]);
    }
}
