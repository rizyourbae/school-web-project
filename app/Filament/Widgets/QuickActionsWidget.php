<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BerandaResource;
use App\Filament\Resources\ContactResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\GalleryResource;
use App\Filament\Resources\NewsResource;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static string $view = 'filament.widgets.quick-actions-widget';

    /**
     * @return array<int, array{label: string, description: string, url: string, icon: string, color: string}>
     */
    protected function getActions(): array
    {
        return [
            [
                'label' => 'Tulis Berita Baru',
                'description' => 'Publikasikan kabar atau prestasi madrasah',
                'url' => NewsResource::getUrl('create'),
                'icon' => 'heroicon-o-pencil-square',
                'color' => 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:ring-emerald-800',
            ],
            [
                'label' => 'Buat Agenda Kegiatan',
                'description' => 'Jadwalkan acara & rundown kegiatan',
                'url' => EventResource::getUrl('create'),
                'icon' => 'heroicon-o-calendar-days',
                'color' => 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:ring-amber-800',
            ],
            [
                'label' => 'Upload Galeri',
                'description' => 'Tambahkan dokumentasi foto terbaru',
                'url' => GalleryResource::getUrl('create'),
                'icon' => 'heroicon-o-photo',
                'color' => 'bg-sky-50 text-sky-700 ring-sky-200 dark:bg-sky-950/50 dark:text-sky-300 dark:ring-sky-800',
            ],
            [
                'label' => 'Kelola Beranda',
                'description' => 'Perbarui headline & poin keunggulan',
                'url' => BerandaResource::getUrl('index'),
                'icon' => 'heroicon-o-home-modern',
                'color' => 'bg-teal-50 text-teal-700 ring-teal-200 dark:bg-teal-950/50 dark:text-teal-300 dark:ring-teal-800',
            ],
            [
                'label' => 'Kelola Kontak',
                'description' => 'Atur alamat, nomor WhatsApp & layanan',
                'url' => ContactResource::getUrl('index'),
                'icon' => 'heroicon-o-phone',
                'color' => 'bg-slate-50 text-slate-700 ring-slate-200 dark:bg-slate-900 dark:text-slate-300 dark:ring-slate-700',
            ],
        ];
    }
}
