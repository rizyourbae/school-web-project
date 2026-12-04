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

    #[Url(except: null)]
    public ?int $selectedDay = null;

    public function mount(): void
    {
        $year = (int) request()->query('calendarYear', now()->year);
        $month = (int) request()->query('calendarMonth', now()->month);

        $this->calendarYear = max(2000, min(2100, $year));
        $this->calendarMonth = max(1, min(12, $month));

        if ($this->selectedDay !== null) {
            $daysInMonth = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->daysInMonth;
            $this->selectedDay = ($this->selectedDay >= 1 && $this->selectedDay <= $daysInMonth)
                ? $this->selectedDay
                : null;
        }
    }

    public function previousMonth(): void
    {
        $prev = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->subMonth();
        $this->calendarYear = max(2000, $prev->year);
        $this->calendarMonth = $prev->month;
        $this->selectedDay = null;
        $this->resetPage();
    }

    public function nextMonth(): void
    {
        $next = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->addMonth();
        $this->calendarYear = min(2100, $next->year);
        $this->calendarMonth = $next->month;
        $this->selectedDay = null;
        $this->resetPage();
    }

    public function selectDate(int $day): void
    {
        $daysInMonth = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->daysInMonth;
        if ($day < 1 || $day > $daysInMonth) {
            return;
        }

        $this->selectedDay = $this->selectedDay === $day ? null : $day;
        $this->resetPage();
    }

    public function clearSelectedDate(): void
    {
        $this->selectedDay = null;
        $this->resetPage();
    }

    #[Computed]
    public function featuredEvent(): ?Event
    {
        return Cache::remember(
            'events.featured',
            now()->addHours(6),
            fn () => Event::query()
                ->published()
                ->upcoming()
                ->orderBy('event_date')
                ->first()
        );
    }

    public function render()
    {
        $year = max(2000, min(2100, (int) $this->calendarYear));
        $month = max(1, min(12, (int) $this->calendarMonth));

        $eventsQuery = Event::query()
            ->select(['id', 'title', 'slug', 'event_date', 'event_time', 'location', 'content'])
            ->published()
            ->latestFirst();

        if ($this->selectedDay !== null) {
            $selectedDate = Carbon::create($year, $month, $this->selectedDay)->toDateString();
            $eventsQuery->whereDate('event_date', $selectedDate);
        }

        $events = $eventsQuery->paginate($this->perPage);

        $calendarEvents = Event::query()
            ->select(['id', 'title', 'slug', 'event_date'])
            ->published()
            ->inMonth($year, $month)
            ->get()
            ->groupBy(fn (Event $event) => $event->event_date?->day ?? Carbon::parse((string) $event->event_date)->day);

        $calendarDate = Carbon::create($year, $month, 1);

        return view('livewire.show-event', [
            'events' => $events,
            'calendarTitle' => $calendarDate->translatedFormat('F Y'),
            'calendarCells' => $this->buildCalendarCells($calendarDate, $calendarEvents),
            'featuredEvent' => $this->featuredEvent,
        ])->title('Kegiatan - MAN 2 Samarinda');
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \Illuminate\Support\Collection<int, Event>>  $calendarEvents
     * @return array<int, array{day: int|null, hasEvent: bool, isSelected: bool, eventCount: int}>
     */
    private function buildCalendarCells(Carbon $calendarDate, $calendarEvents): array
    {
        $cells = [];
        for ($i = 1; $i < $calendarDate->dayOfWeekIso; $i++) {
            $cells[] = ['day' => null, 'hasEvent' => false, 'isSelected' => false, 'eventCount' => 0];
        }

        for ($day = 1; $day <= $calendarDate->daysInMonth; $day++) {
            $eventCount = isset($calendarEvents[$day]) ? $calendarEvents[$day]->count() : 0;
            $cells[] = [
                'day' => $day,
                'hasEvent' => $eventCount > 0,
                'isSelected' => $this->selectedDay === $day,
                'eventCount' => $eventCount,
            ];
        }

        while (count($cells) % 7 !== 0) {
            $cells[] = ['day' => null, 'hasEvent' => false, 'isSelected' => false, 'eventCount' => 0];
        }

        return $cells;
    }
}
