<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Artist\SongController as ArtistSongController;
use App\Http\Controllers\Artist\PostController;

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::middleware('auth')->group(function () {

    Route::get('/me', [AuthController::class, 'me'])
        ->name('me');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::post('/posts', [PostController::class, 'store'])
    ->name('posts.store');

});


Route::get('/', function () {
    return view('haguina');
});

Route::middleware('auth')->prefix('artist')->name('artist.')->group(function () {
    Route::get('/songs/create', [ArtistSongController::class, 'create'])
        ->name('songs.create');

    Route::post('/songs', [ArtistSongController::class, 'store'])
        ->name('songs.store');
    
    Route::get('/songs', [ArtistSongController::class, 'index'])
        ->name('songs.index');
});
Route::get('/login', function () {
    return redirect('/');
})->name('login');
