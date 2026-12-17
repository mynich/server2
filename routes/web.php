<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        'Телефон' => '+7 (999) 123-45-67',
        'Email' => 'example@mail.ru',
        'Адрес' => 'г. Москва, ул. Примерная, д. 1',
        'Telegram' => '@example',
    ];
    return view('pages.contacts', ['contacts' => $contacts]);
})->name('contacts');

Route::get('/galery', function () {
    return view('pages.galery');
})->name('galery');

Route::get('/signin', [AuthController::class, 'create'])->name('auth.signin');

Route::post('/signin', [AuthController::class, 'registration'])->name('auth.registration');