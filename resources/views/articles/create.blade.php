@extends('layouts.app')

@section('title', 'Создать новость')

@section('content')
    <h1>Создать новость</h1>

    <form action="{{ route('articles.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
            >
            @error('title')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Текст новости</label>
            <textarea id="content" name="content" rows="8">{{ old('content') }}</textarea>
            @error('content')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Изображение</label>
            <input type="file" id="image" name="image">
            @error('image')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Создать</button>
        <a href="{{ route('articles.index') }}" class="btn btn-light">Отмена</a>
    </form>
@endsection