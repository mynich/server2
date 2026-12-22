@extends('layouts.app')

@section('title', 'Редактировать комментарий')

@section('content')
    <h1>Редактировать комментарий</h1>

    <form action="{{ route('comments.update', $comment) }}" method="POST" class="form" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="text">Текст комментария:</label>
            <textarea name="text" id="text" class="@error('text') is-invalid @enderror">{{ old('text', $comment->text) }}</textarea>
            @error('text')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn">Сохранить</button>
            <a href="{{ route('articles.show', $comment->article_id) }}" class="btn btn-light">Отмена</a>
        </div>
    </form>
@endsection
