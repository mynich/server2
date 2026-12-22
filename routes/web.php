
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ArticleController;

Route::get('/', [ArticleController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        'Телефон' => '+7 (999) 123-45-67',
        'Email' => 'example@mail.ru',
        'Адрес' => 'г. Москва, ул. Печальная д. 1',
        'Telegram' => '@example',
    ];

    return view('pages.contacts', ['contacts' => $contacts]);
})->name('contacts');

Route::get('/galery', function () {
    return view('pages.galery');
})->name('galery');

// Регистрация
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'create'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Выход и управление статьями
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('articles', ArticleController::class)
        ->except(['index', 'show']);

    Route::resource('articles.comments', CommentController::class)
        ->shallow()
        ->only(['store', 'edit', 'update', 'destroy']);
});

// Просмотр статей доступен всем
Route::resource('articles', ArticleController::class)
    ->only(['index', 'show']);
