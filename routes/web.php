<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ShowHome;
use App\Livewire\ShowAbout;
use App\Livewire\ShowNews;
use App\Livewire\ShowEvent;
use App\Livewire\ShowContact;
use App\Livewire\ShowStaff;
use App\Livewire\ShowFacility;
use App\Livewire\ShowGalery;
use App\Livewire\NewsDetail;
use App\Livewire\EventDetail;

Route::get('/', ShowHome::class)->name('home');
Route::get('/profilmandua', ShowAbout::class)->name('tentang');
Route::get('/berita', ShowNews::class)->name('berita');
Route::get('/berita/{id}', NewsDetail::class)->name('berita.detail');
Route::get('/informasi', ShowEvent::class)->name('informasi');
Route::get('/informasi/{id}', EventDetail::class)->name('informasi.detail');
Route::get('/kontak', ShowContact::class)->name('kontak');
Route::get('/guru-staff', ShowStaff::class)->name('staff');
Route::get('/fasilitas-madrasah', ShowFacility::class)->name('fasilitas');
Route::get('/galeri', ShowGalery::class)->name('galeri');
