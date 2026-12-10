<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController; 

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        'Телефон' => '+7 (999) 123-45-67',
        'Email' => 'example@mail.ru',
        'Адрес' => 'г. Москва, ул. Грустная, д. 1',
        'Telegram' => '@example',
    ];
    return view('pages.contacts', ['contacts' => $contacts]);
})->name('contacts');

Route::get('/galery', function () {
    return view('pages.galery');
})->name('galery');