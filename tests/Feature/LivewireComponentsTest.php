<?php

namespace Tests\Feature;

use App\Livewire\ShowAbout;
use App\Livewire\ShowContact;
use App\Livewire\ShowEvent;
use App\Livewire\ShowFacility;
use App\Livewire\ShowGalery;
use App\Livewire\ShowHome;
use App\Livewire\ShowNews;
use App\Livewire\ShowStaff;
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

    public function test_staff_component_supports_live_search_and_category_selection(): void
    {
        Livewire::test(ShowStaff::class)
            ->assertStatus(200)
            ->set('q', 'Ahmad')
            ->assertSet('q', 'Ahmad')
            ->call('selectCategory', 'Umum')
            ->assertSet('activeCategory', 'Umum')
            ->assertSet('q', '');
    }

    public function test_event_component_clamps_out_of_range_calendar_parameters(): void
    {
        Livewire::withQueryParams(['calendarYear' => 9999, 'calendarMonth' => 99])
            ->test(ShowEvent::class)
            ->assertStatus(200)
            ->assertSet('calendarYear', 2100)
            ->assertSet('calendarMonth', 12);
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
