<?php

namespace App\Livewire;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ShowEvent extends Component
{
    use WithPagination;

    public int $perPage = 5;

    #[Url]
    public int $calendarYear;

    #[Url]
    public int $calendarMonth;

    public function mount(): void
    {
        $year = (int) request()->query('calendarYear', now()->year);
        $month = (int) request()->query('calendarMonth', now()->month);

        $this->calendarYear = max(2000, min(2100, $year));
        $this->calendarMonth = max(1, min(12, $month));
    }

    #[Computed]
    public function featuredEvent(): ?Event
    {
        return Cache::remember(
            'events.featured',
            now()->addHours(6),
            fn () => Event::query()
                ->upcoming()
                ->orderBy('event_date')
                ->first()
        );
    }

    public function render()
    {
        $year = max(2000, min(2100, (int) $this->calendarYear));
        $month = max(1, min(12, (int) $this->calendarMonth));

        $events = Event::query()
            ->select(['id', 'title', 'event_date', 'event_time', 'location', 'content'])
            ->latestFirst()
            ->paginate($this->perPage);

        $calendarEvents = Event::query()
            ->select(['id', 'title', 'event_date'])
            ->inMonth($year, $month)
            ->get()
            ->groupBy(fn (Event $event) => $event->event_date?->day ?? Carbon::parse((string) $event->event_date)->day);

        return view('livewire.show-event', [
            'events' => $events,
            'calendarEvents' => $calendarEvents,
            'calendarMonth' => $month,
            'calendarYear' => $year,
            'featuredEvent' => $this->featuredEvent,
        ])->title('Kegiatan - MAN 2 Samarinda');
    }
}
