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
        $contact = $this->contact;

        return view('livewire.show-contact', [
            'contact' => $contact,
            'waPhone' => $contact?->whatsapp_phone ?? '628115817272',
            'mapsLink' => 'https://maps.google.com/?q='.urlencode('Madrasah Aliyah Negeri 2 Samarinda'),
        ])->title('Kontak - MAN 2 Samarinda');
    }
}
