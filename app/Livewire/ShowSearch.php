<?php

namespace App\Livewire;

use App\Services\GlobalSearchService;
use Livewire\Attributes\Url;
use Livewire\Component;

class ShowSearch extends Component
{
    #[Url(except: '')]
    public string $q = '';

    #[Url(except: 'semua')]
    public string $type = 'semua';

    public function setType(string $type): void
    {
        $this->type = in_array($type, ['semua', 'berita', 'kegiatan', 'guru', 'fasilitas'], true)
            ? $type
            : 'semua';
    }

    public function clearQuery(): void
    {
        $this->q = '';
        $this->type = 'semua';
    }

    public function render(GlobalSearchService $searchService)
    {
        $results = $searchService->search($this->q);
        $totalCount = $results['news']->count()
            + $results['events']->count()
            + $results['teachers']->count()
            + $results['facilities']->count();

        return view('livewire.show-search', [
            'results' => $results,
            'totalCount' => $totalCount,
            'hasQuery' => mb_strlen(trim($this->q)) >= 2,
        ])->title('Pencarian - MAN 2 Samarinda');
    }
}
