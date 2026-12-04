<?php

namespace Tests\Feature;

use App\Livewire\EventDetail;
use App\Livewire\NewsDetail;
use App\Livewire\ShowAbout;
use App\Livewire\ShowContact;
use App\Livewire\ShowEvent;
use App\Livewire\ShowFacility;
use App\Livewire\ShowGalery;
use App\Livewire\ShowHome;
use App\Livewire\ShowNews;
use App\Livewire\ShowStaff;
use App\Models\Event;
use App\Models\News;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireComponentsTest extends TestCase
{
    public function test_home_component_filters_programs_and_months(): void
    {
        Livewire::test(ShowHome::class)
            ->assertStatus(200)
            ->set('selectedMonth', '1')
            ->assertSet('selectedMonth', '1')
            ->call('filterPrograms', 'reguler')
            ->assertSet('filter', 'reguler');
    }

    public function test_staff_component_supports_live_search_category_selection_and_reset(): void
    {
        Livewire::test(ShowStaff::class)
            ->assertStatus(200)
            ->set('q', 'Ahmad')
            ->assertSet('q', 'Ahmad')
            ->call('resetSearch')
            ->assertSet('q', '')
            ->call('selectCategory', 'Umum')
            ->assertSet('activeCategory', 'Umum')
            ->assertSet('q', '');
    }

    public function test_news_component_supports_search_category_filter_and_reset(): void
    {
        Livewire::test(ShowNews::class)
            ->assertStatus(200)
            ->set('q', 'Prestasi')
            ->assertSet('q', 'Prestasi')
            ->call('selectCategory', 'Akademik')
            ->assertSet('category', 'Akademik')
            ->assertDontSee('data-aos=', false)
            ->call('resetFilters')
            ->assertSet('category', '')
            ->assertSet('q', '');
    }

    public function test_event_component_clamps_params_and_supports_interactive_calendar(): void
    {
        Livewire::withQueryParams(['calendarYear' => 9999, 'calendarMonth' => 99])
            ->test(ShowEvent::class)
            ->assertStatus(200)
            ->assertSet('calendarYear', 2100)
            ->assertSet('calendarMonth', 12)
            ->call('selectDate', 15)
            ->assertSet('selectedDay', 15)
            ->assertDontSee('data-aos=', false)
            ->call('selectDate', 15)
            ->assertSet('selectedDay', null)
            ->call('previousMonth')
            ->assertSet('calendarMonth', 11)
            ->call('nextMonth')
            ->assertSet('calendarMonth', 12);
    }

    public function test_gallery_component_supports_category_filtering(): void
    {
        Livewire::test(ShowGalery::class)
            ->assertStatus(200)
            ->call('selectCategory', 'Kegiatan')
            ->assertSet('category', 'Kegiatan')
            ->assertDontSee('data-aos=', false)
            ->call('selectCategory', 'Kegiatan')
            ->assertSet('category', '');
    }

    public function test_detail_components_mount_by_slug(): void
    {
        if ($news = News::query()->first()) {
            Livewire::test(NewsDetail::class, ['slug' => $news->slug])
                ->assertStatus(200)
                ->assertSee($news->title);
        }

        if ($event = Event::query()->first()) {
            Livewire::test(EventDetail::class, ['slug' => $event->slug])
                ->assertStatus(200)
                ->assertSee($event->title);
        }

        $this->assertTrue(true);
    }

    public function test_all_public_livewire_components_render_cleanly(): void
    {
        foreach (
            [
                ShowAbout::class,
                ShowNews::class,
                ShowFacility::class,
                ShowGalery::class,
                ShowContact::class,
            ] as $componentClass
        ) {
            Livewire::test($componentClass)->assertStatus(200);
        }
    }
}
