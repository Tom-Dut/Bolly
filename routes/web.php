<?php

use App\Http\Controllers\AvisController;
use App\Models\Article;
use App\Http\Controllers\Auth\ProfilController;
use App\Models\Rythme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;



Route::get('/', [ArticleController::class, 'index'])->name('accueil');

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/utilisateur/{user}', [ProfilController::class, 'showPublic'])->name('utilisateur.show');

Route::middleware(['auth'])->group(function () {
    Route::post('/utilisateur/{user}/follow', [ProfilController::class, 'toggleFollow'])->name('utilisateur.follow');
    Route::get('/personnel', [ProfilController::class, 'show'])->name('personnel.show');
    Route::get('/personnel/edit', [ProfilController::class, 'edit'])->name('personnel.edit');
    Route::put('/personnel', [ProfilController::class, 'update'])->name('personnel.update');
    Route::patch('/personnel/password', [ProfilController::class, 'updatePassword'])->name('personnel.password.update');
    Route::delete('/personnel', [ProfilController::class, 'destroy'])->name('personnel.destroy');
    Route::post('/articles/{article}/like', [ArticleController::class, 'like'])
        ->name('articles.like')
        ->middleware('auth');

    Route::post('/articles/{article}/avis', [AvisController::class, 'store'])
        ->name('articles.avis.store');
});

Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
Route::middleware(['auth'])->delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
Route::get('/notifications/{id}/read', function ($id) {
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();
    return redirect()->route('articles.show', $notification->data['article_id']);
})->middleware('auth')->name('notifications.read');