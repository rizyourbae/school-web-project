<?php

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
use Illuminate\Support\Facades\Route;

Route::get('/', ShowHome::class)->name('home');
Route::get('/profilmandua', ShowAbout::class)->name('tentang');
Route::get('/berita', ShowNews::class)->name('berita');

Route::get('/berita/{id}', function (int $id) {
    $news = News::query()->select(['id', 'slug'])->findOrFail($id);

    return redirect()->route('berita.detail', $news, 301);
})->whereNumber('id');

Route::get('/berita/{slug}', NewsDetail::class)->name('berita.detail');

Route::get('/informasi', ShowEvent::class)->name('informasi');

Route::get('/informasi/{id}', function (int $id) {
    $event = Event::query()->select(['id', 'slug'])->findOrFail($id);

    return redirect()->route('informasi.detail', $event, 301);
})->whereNumber('id');

Route::get('/informasi/{slug}', EventDetail::class)->name('informasi.detail');

Route::get('/kontak', ShowContact::class)->name('kontak');
Route::get('/guru-staff', ShowStaff::class)->name('staff');
Route::get('/fasilitas-madrasah', ShowFacility::class)->name('fasilitas');
Route::get('/galeri', ShowGalery::class)->name('galeri');
