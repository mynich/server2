<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\NotificationController;

// Главная страница
Route::get('/', [ArticleController::class, 'index'])->name('home');

// Статические страницы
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

// Регистрация и вход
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

// Маршруты для авторизованных пользователей
Route::middleware('auth:sanctum')->group(function () {
    // Уведомления
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])
        ->name('notifications.open');

    // Выход
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Управление статьями
    Route::resource('articles', ArticleController::class)
        ->except(['index', 'show']);

    // Комментарии
    Route::resource('articles.comments', CommentController::class)
        ->shallow()
        ->only(['store', 'edit', 'update', 'destroy']);

    // Модерация комментариев — только модератор
    Route::middleware('can:moderate-comments')
        ->prefix('moderation')
        ->name('comments.moderation.')
        ->group(function () {
            Route::get('/comments', [CommentModerationController::class, 'index'])
                ->name('index');

            Route::patch('/comments/{comment}/approve', [CommentModerationController::class, 'approve'])
                ->name('approve');

            Route::delete('/comments/{comment}/reject', [CommentModerationController::class, 'reject'])
                ->name('reject');
        });
});

// Просмотр статей доступен всем
Route::resource('articles', ArticleController::class)
    ->only(['index', 'show'])
    ->middleware('track.article.views');
