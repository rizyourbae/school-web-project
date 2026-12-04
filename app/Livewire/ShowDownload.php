<?php

namespace App\Livewire;

use App\Models\Download;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDownload extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $q = '';

    public function updatedQ(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $category): void
    {
        $this->category = $this->category === $category ? '' : $category;
        $this->resetPage();
    }

    public function render()
    {
        $categories = Download::query()
            ->active()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values();

        $query = Download::query()
            ->active()
            ->orderByDesc('id');

        if ($this->category !== '') {
            $query->where('category', $this->category);
        }

        $search = trim($this->q);
        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('livewire.show-download', [
            'downloads' => $query->paginate(10),
            'categories' => $categories,
        ])->title('Pusat Unduhan - MAN 2 Samarinda');
    }
}
