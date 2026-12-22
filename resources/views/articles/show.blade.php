@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <small style="color: #888;">
        {{ $article->created_at->format('d.m.Y') }}
    </small>

    <h1>{{ $article->title }}</h1>

    @if ($article->image)
        <img
            src="{{ asset('images/' . $article->image) }}"
            alt="{{ $article->title }}"
            style="max-width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; margin: 15px 0;"
        >
    @endif

    <div style="margin: 15px 0;">
        {!! nl2br(e($article->content)) !!}
    </div>

    <div class="actions">
        <a href="{{ route('articles.index') }}" class="btn btn-light">
            К списку новостей
        </a>

        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}" class="btn">
                Изменить
            </a>
        @endcan

        @can('delete', $article)
            <form
                action="{{ route('articles.destroy', $article) }}"
                method="POST"
                onsubmit="return confirm('Удалить новость вместе с комментариями?');"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Удалить
                </button>
            </form>
        @endcan
    </div>

    <hr style="margin: 30px 0;">

    @php
        $approvedComments = $article->comments->where('is_approved', true);
    @endphp

    <h2>Комментарии ({{ $approvedComments->count() }})</h2>

    <div style="margin-top: 15px;">
        @forelse ($approvedComments as $comment)
            <div class="comment">
                <small>
                    {{ $comment->user->name }}
                    ·
                    {{ $comment->created_at->format('d.m.Y H:i') }}
                </small>

                <p>{!! nl2br(e($comment->text)) !!}</p>

                <div class="actions">
                    @can('update-comment', $comment)
                        <a
                            href="{{ route('comments.edit', $comment) }}"
                            class="btn btn-light"
                        >
                            Изменить
                        </a>
                    @endcan

                    @can('delete-comment', $comment)
                        <form
                            action="{{ route('comments.destroy', $comment) }}"
                            method="POST"
                            onsubmit="return confirm('Удалить комментарий?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Удалить
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse
    </div>

    <div style="margin-top: 25px;">
        @auth
            <h3>Добавить комментарий</h3>

            <form
                action="{{ route('articles.comments.store', $article) }}"
                method="POST"
                class="form"
                style="margin-top: 10px;"
            >
                @csrf

                <div class="form-group">
                    <textarea
                        name="text"
                        rows="4"
                        class="@error('text') is-invalid @enderror"
                    >{{ old('text') }}</textarea>

                    @error('text')
                        <div class="field-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn">
                    Отправить
                </button>
            </form>
        @else
            <p>
                <a href="{{ route('login') }}">Войдите</a>,
                чтобы оставить комментарий.
            </p>
        @endauth
    </div>
@endsection
