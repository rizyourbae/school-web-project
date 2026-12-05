<?php

use App\Http\Controllers\DownloadFileController;
use App\Http\Controllers\EventIcsController;
use App\Http\Controllers\SitemapController;
use App\Livewire\EventDetail;
use App\Livewire\KkmEventDetail;
use App\Livewire\KkmNewsDetail;
use App\Livewire\NewsDetail;
use App\Livewire\ShowAbout;
use App\Livewire\ShowContact;
use App\Livewire\ShowDownload;
use App\Livewire\ShowEvent;
use App\Livewire\ShowExtracurricular;
use App\Livewire\ShowFacility;
use App\Livewire\ShowGalery;
use App\Livewire\ShowHome;
use App\Livewire\ShowKkmPortal;
use App\Livewire\ShowNews;
use App\Livewire\ShowSearch;
use App\Livewire\ShowSpmb;
use App\Livewire\ShowStaff;
use App\Models\Event;
use App\Models\News;
use App\Support\PublicCache;
use Filament\Notifications\Notification;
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

Route::get('/informasi/{slug}/kalender.ics', EventIcsController::class)->name('informasi.ics');
Route::get('/informasi/{slug}', EventDetail::class)->name('informasi.detail');

Route::get('/kontak', ShowContact::class)->name('kontak');
Route::get('/guru-staff', ShowStaff::class)->name('staff');
Route::get('/fasilitas-madrasah', ShowFacility::class)->name('fasilitas');
Route::get('/galeri', ShowGalery::class)->name('galeri');
Route::get('/ekstrakurikuler', ShowExtracurricular::class)->name('ekstrakurikuler');
Route::get('/unduhan', ShowDownload::class)->name('unduhan');
Route::get('/unduhan/{download}/file', DownloadFileController::class)->name('unduhan.file');
Route::get('/spmb', ShowSpmb::class)->name('spmb');
Route::get('/kkm-ma', ShowKkmPortal::class)->name('kkm.index');
Route::get('/kkm-ma/berita/{slug}', KkmNewsDetail::class)->name('kkm.berita.detail');
Route::get('/kkm-ma/kegiatan/{slug}', KkmEventDetail::class)->name('kkm.kegiatan.detail');
Route::get('/cari', ShowSearch::class)->name('cari');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::post('/admin/cache/flush', function () {
    PublicCache::flushAll();

    Notification::make()
        ->title('Cache publik berhasil dibersihkan')
        ->success()
        ->send();

    return back();
})->middleware('auth')->name('admin.cache.flush');
