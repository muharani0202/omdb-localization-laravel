<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanelControl\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\FavoriteController;


Route::get('/', [AuthController::class, 'index'])->name('login');
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'register_process'])->name('signup');
Route::post('/login', [AuthController::class, 'login'])->name('signin');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/signout', [AuthController::class, 'signout'])->name('signout');
Route::get('/language/{locale}', [AuthController::class, 'changeLanguage'])->name('language.change');
Route::prefix('panel_control')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'id'])) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');

Route::get('/movies', [MovieController::class, 'index'])
    ->name('movies.index');

Route::post('/favorites', [FavoriteController::class, 'store'])
    ->name('favorites.store');

Route::get('/favorites', [FavoriteController::class, 'index'])
    ->name('favorites.index');

Route::get('/My', [FavoriteController::class, 'index'])
    ->name('favorites.index');

Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']
)->name('favorites.destroy');