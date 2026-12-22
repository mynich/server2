{{-- Общие поля формы создания и редактирования новости. $article — только при редактировании. --}}
<div class="form-group">
    <label for="title">Заголовок:</label>
    <input type="text" name="title" id="title" value="{{ old('title', $article->title ?? '') }}"
           class="@error('title') is-invalid @enderror">
    @error('title')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="content">Текст:</label>
    <textarea name="content" id="content" class="@error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="image">Картинка (jpg, png, webp, до 2 МБ){{ isset($article) ? ' — выберите файл, чтобы заменить текущую' : '' }}:</label>

    @if (isset($article) && $article->image)
        <img src="{{ asset('images/' . $article->image) }}" alt="" style="display: block; max-width: 200px; margin-bottom: 8px; border-radius: 4px;">
    @endif

    <input type="file" name="image" id="image" accept="image/*" class="@error('image') is-invalid @enderror">
    @error('image')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>
