<?php

use App\Http\Controllers\Admin\BuildUploadController;
use App\Http\Middleware\EnsureActiveCatalogStaff;
use App\Livewire\Public\AboutPage;
use App\Livewire\Public\ContactPage;
use App\Livewire\Public\DetailPage;
use App\Livewire\Public\DonatePage;
use App\Livewire\Public\HomePage;
use App\Livewire\Public\LibraryPage;
use Illuminate\Support\Facades\Route;

Route::livewire('/', HomePage::class)->name('home');
Route::livewire('/library', LibraryPage::class)->name('library');
Route::livewire('/games/{slug}', DetailPage::class)->name('games.show');
Route::livewire('/about', AboutPage::class)->name('about');
Route::livewire('/contact', ContactPage::class)->name('contact');
Route::livewire('/donate', DonatePage::class)->name('donate');

Route::prefix('admin/build-uploads')
    ->name('admin.build-uploads.')
    ->middleware(['auth:admin', EnsureActiveCatalogStaff::class])
    ->controller(BuildUploadController::class)
    ->group(function (): void {
        Route::get('/{uploadId}', 'status')->whereUuid('uploadId')->name('status');
        Route::post('/chunks', 'chunk')->name('chunks');
        Route::post('/complete', 'complete')->name('complete');
        Route::delete('/{uploadId}', 'abort')->whereUuid('uploadId')->name('abort');
    });

require __DIR__.'/settings.php';
