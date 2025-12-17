<?php

use App\Models\Article;
use App\Http\Controllers\Auth\ProfilController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;



Route::get('/', function () {
    if (session()->has('selection_articles_accueil')) {
        $ids = session('selection_articles_accueil');
        $articles = Article::whereIn('id', $ids)->get();

        $articles = $articles->sortBy(function ($model) use ($ids) {
            return array_search($model->id, $ids);
        });
    }
    if (!isset($articles) || $articles->isEmpty()) {
        $articles = Article::inRandomOrder()->take(6)->get();

        session(['selection_articles_accueil' => $articles->pluck('id')->toArray()]);
    }
    return view('welcome', compact('articles'));
})->name('accueil');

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
Route::middleware(['auth'])->group(function () {
    Route::get('/utilisateur', [ProfilController::class, 'show'])->name('utilisateur.show');
    Route::get('/utilisateur/edit', [ProfilController::class, 'edit'])->name('utilisateur.edit');
    Route::put('/utilisateur', [ProfilController::class, 'update'])->name('utilisateur.update');
    Route::patch('/utilisateur/password', [ProfilController::class, 'updatePassword'])->name('utilisateur.password.update');
    Route::delete('/utilisateur', [ProfilController::class, 'destroy'])->name('utilisateur.destroy');
});
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

