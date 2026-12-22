@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    <form action="{{ route('register.store') }}" method="POST" class="form" style="margin-top: 20px;">
        @csrf

        <div class="form-group">
            <label for="name">Имя:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="@error('name') is-invalid @enderror">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
        </div>

        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" name="password" id="password" class="@error('password') is-invalid @enderror">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Повторите пароль:</label>
            <input type="password" name="password_confirmation" id="password_confirmation">
        </div>

        <button type="submit" class="btn">Зарегистрироваться</button>
        <p style="margin-top: 15px;">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </form>
@endsection
