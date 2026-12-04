<?php

namespace App\Livewire;

use App\Models\Teacher;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class ShowStaff extends Component
{
    #[Url(except: '')]
    public string $activeCategory = '';

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: 'nama')]
    public string $search_by = 'nama';

    public function mount(): void
    {
        if ($this->activeCategory === '') {
            $this->activeCategory = $this->categories[0] ?? '';
        }
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function categories(): array
    {
        return Cache::remember(
            'staff.categories',
            now()->addHours(6),
            fn () => Teacher::query()
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->values()
                ->all()
        );
    }

    public function selectCategory(string $category): void
    {
        $this->activeCategory = $category;
        $this->q = '';
    }

    public function resetSearch(): void
    {
        $this->q = '';
    }

    public function render()
    {
        $searchTerm = trim($this->q);
        $query = Teacher::query()->select(['id', 'name', 'position', 'subject', 'category', 'photo']);

        if ($searchTerm !== '') {
            $column = match ($this->search_by) {
                'bidang' => 'subject',
                'jabatan' => 'position',
                default => 'name',
            };

            $staffs = $query
                ->where($column, 'like', "%{$searchTerm}%")
                ->orderBy('name')
                ->get();

            $displayCategory = $staffs->first()?->category ?? $this->activeCategory;
        } else {
            $staffs = $query
                ->where('category', $this->activeCategory)
                ->orderBy('name')
                ->get();

            $displayCategory = $this->activeCategory;
        }

        return view('livewire.show-staff', [
            'staffs' => $staffs,
            'categories' => $this->categories,
            'activeCategory' => $displayCategory,
            'q' => $this->q,
            'search_by' => $this->search_by,
        ])->title('Guru & Staff - MAN 2 Samarinda');
    }
}
