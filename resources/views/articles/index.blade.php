@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">

        @forelse ($articles as $article)
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">

                @if ($article->image)
                    <img
                    src="{{ file_exists(public_path('images/' . $article->image))
                        ? asset('images/' . $article->image)
                        : asset('storage/' . $article->image) }}"
                        alt="{{ $article->title }}"
                        style="width: 100%; height: 200px; object-fit: cover;"
                    >
                @endif

                <div style="padding: 15px;">
                    <small>{{ $article->created_at->format('d.m.Y') }}</small>

                    <h3>{{ $article->title }}</h3>

                    <p>{{ Str::limit($article->content, 150) }}</p>

                    <a href="{{ route('articles.show', $article) }}">
                        Читать новость
                    </a>
                </div>
            </div>
        @empty
            <p>Новостей пока нет.</p>
        @endforelse

    </div>

    <style>
        nav[role="navigation"] svg {
            width: 20px !important;
            height: 20px !important;
            display: inline-block;
        }
    </style>

    <div style="margin-top: 25px;">
        {{ $articles->links() }}
    </div>
@endsection