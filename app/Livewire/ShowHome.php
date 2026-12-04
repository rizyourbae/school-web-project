<?php

namespace App\Livewire;

use App\Models\Beranda;
use App\Models\Contact;
use App\Models\Event;
use App\Models\News;
use App\Models\Program;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ShowHome extends Component
{
    public string $filter = '*';

    public string $selectedMonth = 'all';

    #[Computed]
    public function beranda(): ?Beranda
    {
        return Cache::remember(
            'home.beranda',
            now()->addHours(6),
            fn () => Beranda::query()->first()
        );
    }

    #[Computed]
    public function contact(): ?Contact
    {
        return Cache::remember(
            'contact.info',
            now()->addHours(6),
            fn () => Contact::query()->first()
        );
    }

    #[Computed]
    public function recentNews(): Collection
    {
        return Cache::remember(
            'home.recent_news',
            now()->addHours(6),
            fn () => News::query()
                ->select(['id', 'title', 'slug', 'author', 'date', 'image', 'category'])
                ->published()
                ->latestPublished()
                ->take(3)
                ->get()
        );
    }

    #[Computed]
    public function programs(): Collection
    {
        $programs = Cache::remember(
            'home.programs',
            now()->addHours(6),
            fn () => Program::query()
                ->select(['id', 'name', 'type', 'badge', 'description', 'image', 'order'])
                ->ordered()
                ->get()
        );

        if ($this->filter === '*') {
            return $programs;
        }

        return $programs->where('type', $this->filter)->values();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function months(): array
    {
        $monthNumbers = Cache::remember(
            'home.available_months',
            now()->addHours(6),
            fn () => Event::query()
                ->published()
                ->whereNotNull('event_date')
                ->pluck('event_date')
                ->map(fn ($date) => Carbon::parse($date)->month)
                ->unique()
                ->sort()
                ->values()
                ->all()
        );

        $months = [];
        foreach ($monthNumbers as $monthNumber) {
            $months[$monthNumber] = Carbon::create(null, $monthNumber, 1)->translatedFormat('F');
        }

        return $months;
    }

    #[Computed]
    public function events(): Collection
    {
        $month = $this->selectedMonth === 'all'
            ? 'all'
            : (string) max(1, min(12, (int) $this->selectedMonth));

        return Cache::remember(
            "home.events.month.{$month}",
            now()->addHours(6),
            function () use ($month) {
                $query = Event::query()
                    ->select(['id', 'title', 'slug', 'event_date', 'event_time', 'location', 'content'])
                    ->published()
                    ->latestFirst();

                if ($month !== 'all') {
                    $query->whereMonth('event_date', (int) $month);
                }

                return $query->limit(4)->get();
            }
        );
    }

    public function filterPrograms(string $type): void
    {
        $this->filter = $type;
    }

    public function render()
    {
        return view('livewire.show-home', [
            'beranda' => $this->beranda,
            'contact' => $this->contact,
            'recentNews' => $this->recentNews,
            'programs' => $this->programs,
            'events' => $this->events,
            'months' => $this->months,
            'selectedMonth' => $this->selectedMonth,
        ])->title('Beranda - MAN 2 Samarinda');
    }
}
