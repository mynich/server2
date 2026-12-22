<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body>
    <h2>Добавлена новая статья!</h2>

    <p><strong>Название:</strong> {{ $article->title }}</p>

    <p><strong>Содержание:</strong></p>

    <p>{{ $article->content }}</p>

    <p>
        Уведомление отправлено автоматически.
    </p>
</body>
</html>