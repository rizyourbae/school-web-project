<?php

namespace App\Livewire;

use App\Models\Event;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class EventDetail extends Component
{
    #[Locked]
    public int $eventId;

    public function mount(int $id): void
    {
        $this->eventId = $id;
        $this->event;
    }

    #[Computed]
    public function event(): Event
    {
        return Cache::remember(
            "event.detail.{$this->eventId}",
            now()->addHours(6),
            fn () => Event::query()->findOrFail($this->eventId)
        );
    }

    #[Computed]
    public function latestEvents(): Collection
    {
        return Event::query()
            ->select(['id', 'title', 'event_date', 'location'])
            ->where('id', '!=', $this->eventId)
            ->latestFirst()
            ->limit(3)
            ->get();
    }

    public function render()
    {
        return view('livewire.event-detail', [
            'event' => $this->event,
            'latestEvents' => $this->latestEvents,
        ])->title($this->event->title.' - MAN 2 Samarinda');
    }
}
