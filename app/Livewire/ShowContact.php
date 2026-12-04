<?php

namespace App\Livewire;

use App\Models\Contact;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ShowContact extends Component
{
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
        return view('livewire.show-contact', [
            'contact' => $this->contact,
        ])->title('Kontak - MAN 2 Samarinda');
    }
}
