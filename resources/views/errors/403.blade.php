@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <h1>403 — доступ запрещён</h1>
    <p style="margin: 15px 0;">{{ $exception->getMessage() ?: 'У вас нет прав для выполнения этого действия.' }}</p>
    <a href="{{ route('home') }}" class="btn">На главную</a>
@endsection
