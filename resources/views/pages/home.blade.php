@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Новости и статьи</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
        @foreach ($articles as $article)
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
                
                <a href="{{ route('galery') }}">
                    <img src="{{ asset('images/' . $article['preview_image']) }}" alt="{{ $article['name'] }}" style="width: 100%; height: 200px; object-fit: cover;">
                </a>

                <div style="padding: 15px; display: flex; flex-direction: column; flex-grow: 1;">
                    <small style="color: #888;">{{ $article['date'] }}</small>
                    <h3 style="margin: 10px 0;">{{ $article['name'] }}</h3>
                    
                    @if (isset($article['shortDesc']))
                        <p style="color: #555; flex-grow: 1;">{{ $article['shortDesc'] }}</p>
                    @else
                        <p style="color: #555; flex-grow: 1;">{{ Str::limit($article['desc'], 100) }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection