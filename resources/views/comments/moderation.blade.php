@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>

    @if ($comments->isEmpty())
        <p>Нет комментариев, ожидающих модерации.</p>
    @else
        @foreach ($comments as $comment)
            <div class="comment">
                <h3>
                    Новость: {{ $comment->article->title }}
                </h3>

                <p>
                    <strong>Автор:</strong>
                    {{ $comment->user->name }}
                </p>

                <p>{{ $comment->text }}</p>

                <small>
                    {{ $comment->created_at->format('d.m.Y H:i') }}
                </small>

                <div class="actions">
                    <form
                        action="{{ route('comments.moderation.approve', $comment) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn">
                            Одобрить
                        </button>
                    </form>

                    <form
                        action="{{ route('comments.moderation.reject', $comment) }}"
                        method="POST"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Отклонить
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection