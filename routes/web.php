<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HallsController;
use App\Http\Controllers\PhotographerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use App\UserRoles;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::post('/', 'contact')->name('contact');
    Route::get('/rules', 'rules')->name('rules');
});

Route::get('/booking', function () {
    return view('pages.booking');
})->name('booking');

Route::controller(AuthController::class)->group(function (): void {
    Route::post('logout', 'logout')->name('logout');
});

Route::prefix('halls')->controller(HallsController::class)->group(function () {
    Route::get('/', 'index')->name('halls.index');
    Route::get('/{hall}', 'show')->name('halls.show');
});

Route::prefix('photographer')->controller(PhotographerController::class)->group(function () {
    Route::get('/', 'index')->name('photographers');
    Route::get('/{photographer}', 'show')->name('photographer.show');
});

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::get('/', 'view')->name('auth.view');
});

Route::prefix('profile')->controller(ProfileController::class)->middleware('auth')->group(function () {
    Route::get('/', 'home')->name('profile.home');
    Route::get('/albums', 'albumsView')->name('profile.albums');
    Route::get('/albums/{album}', 'edit')->name('profile.albums.edit');
    Route::get('/bookings', 'bookings')->name('profile.bookings');
    Route::get('/bookings/{booking}', 'showBooking')->name('profile.bookings.show');
    Route::get('/portfolio', 'portfolio')
        ->middleware('role:' . UserRoles::Photographer->value)
        ->name('profile.portfolio');
});

Route::prefix('albums')->controller(AlbumController::class)->group(function () {
    Route::get('/create', 'create')->name('album.create')->middleware(['auth', 'role:' . UserRoles::Photographer->value]);
    Route::get('/{album}', 'showAlbum')->name('album.show');
});
