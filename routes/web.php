<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::post('/', 'contact')->name('contact');
    Route::get('/booking', 'booking')->name('booking');
    Route::post('/booking', 'storeBooking')->name('booking.store');
    Route::get('/rules', 'rules')->name('rules');
});

Route::controller(\App\Http\Controllers\AuthController::class)->group(function (): void {
    Route::post('logout', 'logout')->name('logout');
});

Route::prefix('profile')->controller(\App\Http\Controllers\ProfileController::class)->middleware('auth')->group(function () {
    Route::get('/', 'profile')->name('profile');
});

Route::prefix('halls')->controller(\App\Http\Controllers\HallsController::class)->group(function () {
    Route::get('/', 'index')->name('halls.index');
    Route::get('/{hall}', 'show')->name('halls.show');
});

Route::prefix('photographer')->controller(\App\Http\Controllers\PhotographerController::class)->group(function () {
    Route::get('/', 'index')->name('photographers');
    Route::get('/{photographer}', 'show')->name('photographer.show');
});

Route::prefix('auth')->controller(\App\Http\Controllers\AuthController::class)->group(function () {
    Route::get('/', 'view')->name('auth.view');
});

Route::prefix('profile')->controller(\App\Http\Controllers\ProfileController::class)->group(function () {
    Route::get('/', 'home')->name('profile.home');
    Route::get('/albums', 'albumsView')->name('profile.albums');

});

Route::prefix('albums')->controller(AlbumController::class)->group(function () {
    Route::get('/create', 'create')->name('album.create')->middleware(['auth', 'role:' . \App\UserRoles::Photographer->value]);
    Route::get('/{album}', 'showAlbum')->name('album.show');
});


