@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
        @forelse ($articles as $article)
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">

                @if ($article->image)
                    <img src="{{ asset('images/' . $article->image) }}" alt="{{ $article->title }}" style="width: 100%; height: 200px; object-fit: cover;">
                @endif

                <div style="padding: 15px; display: flex; flex-direction: column; flex-grow: 1;">
                    <small style="color: #888;">{{ $article->created_at->format('d.m.Y') }}</small>
                    <h3 style="margin: 10px 0;">{{ $article->title }}</h3>
                    <p style="color: #555; flex-grow: 1;">{{ Str::limit($article->content, 150) }}</p>
                </div>
            </div>
        @empty
            <p>Новостей пока нет.</p>
        @endforelse
    </div>
@endsection
