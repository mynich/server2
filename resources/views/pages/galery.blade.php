@extends('layouts.app')

@section('title', 'Галерея')

@section('content')
    <h1>Галерея</h1>
    
    <div style="display: flex; flex-direction: column; gap: 40px; margin-top: 20px;">
        @php
            $jsonPath = public_path('articles.json');
            $articles = file_exists($jsonPath) ? json_decode(file_get_contents($jsonPath), true) : [];
        @endphp

        @foreach ($articles as $article)
            <div style="text-align: center; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                <h2>{{ $article['name'] }}</h2>
                <img src="{{ asset('images/' . $article['full_image']) }}" alt="{{ $article['name'] }}" style="max-width: 100%; height: auto; border-radius: 8px; margin: 15px 0;">
                <p style="color: #555; text-align: left; max-width: 800px; margin: 0 auto;">{{ $article['desc'] }}</p>
            </div>
        @endforeach
    </div>
@endsection