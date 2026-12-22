@extends('layouts.app')

@section('title', 'Редактировать новость')

@section('content')
    <h1>Редактировать новость</h1>

    <form action="{{ route('articles.update', $article) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $article->title) }}"
            >
            @error('title')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Текст новости</label>
            <textarea id="content" name="content" rows="8">{{ old('content', $article->content) }}</textarea>
            @error('content')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        @if ($article->image)
            <p>Текущее изображение:</p>
            <img
                src="{{ asset('images/' . $article->image) }}"
                alt="{{ $article->title }}"
                style="max-width: 200px;"
            >
        @endif

        <div class="form-group">
            <label for="image">Новое изображение</label>
            <input type="file" id="image" name="image">
            @error('image')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Сохранить изменения</button>
        <a href="{{ route('articles.show', $article) }}" class="btn btn-light">Отмена</a>
    </form>
@endsection