@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>

    <form action="{{ route('login.store') }}" method="POST" class="form" style="margin-top: 20px;">
        @csrf

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
        </div>

        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" name="password" id="password" class="@error('password') is-invalid @enderror">
        </div>

        <div class="form-group">
            <label><input type="checkbox" name="remember" value="1"> Запомнить меня</label>
        </div>

        <button type="submit" class="btn">Войти</button>
        <p style="margin-top: 15px;">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
    </form>
@endsection
