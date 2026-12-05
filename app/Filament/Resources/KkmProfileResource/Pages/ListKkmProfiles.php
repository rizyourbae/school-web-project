<?php

namespace App\Filament\Resources\KkmProfileResource\Pages;

use App\Filament\Resources\KkmProfileResource;
use App\Filament\Resources\Pages\SingletonListRecords;

class ListKkmProfiles extends SingletonListRecords
{
    protected static string $resource = KkmProfileResource::class;

    protected static ?string $title = 'Profil KKM-MA';
}
