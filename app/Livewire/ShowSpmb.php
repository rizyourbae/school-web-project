<?php

namespace App\Livewire;

use App\Models\Contact;
use App\Models\Download;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ShowSpmb extends Component
{
    #[Computed]
    public function brochures(): Collection
    {
        return Cache::remember(
            'spmb.brochures',
            now()->addHours(6),
            fn () => Download::query()
                ->active()
                ->where('category', 'Brosur SPMB')
                ->latest('id')
                ->limit(4)
                ->get()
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

    public function render()
    {
        return view('livewire.show-spmb', [
            'brochures' => $this->brochures,
            'contact' => $this->contact,
            'waPhone' => $this->contact?->whatsapp_phone ?? '628115817272',
        ])->title('Informasi SPMB / PPDB - MAN 2 Samarinda');
    }
}
