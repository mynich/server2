<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Мой сайт')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header { background: #2c3e50; padding: 15px 30px; }

        .nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
        }

        .nav a, .nav .link-button {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        .nav a:hover, .nav .link-button:hover {
            text-decoration: underline;
        }

        .nav .spacer { flex: 1; }
        .nav .user { color: #cfd8dc; }

        .link-button {
            background: none;
            border: none;
            cursor: pointer;
            font: inherit;
            font-weight: bold;
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        footer {
            background: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 15px;
        }

        .btn {
            display: inline-block;
            background: #2c3e50;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn:hover { background: #3d566e; }
        .btn-danger { background: #c0392b; }
        .btn-danger:hover { background: #a93226; }
        .btn-light { background: #ecf0f1; color: #2c3e50; }
        .btn-light:hover { background: #dfe6e9; }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .actions form { margin: 0; }

        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-error ul { margin: 0; padding-left: 20px; }

        .form { max-width: 600px; }

        .form-group { margin-bottom: 15px; }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input[type=text],
        .form-group input[type=email],
        .form-group input[type=password],
        .form-group textarea,
        .form-group input[type=file] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font: inherit;
        }

        .form-group textarea { min-height: 160px; }
        .field-error { color: #c0392b; font-size: 14px; margin-top: 4px; }
        .is-invalid { border-color: #c0392b !important; }

        .pagination ul {
            list-style: none;
            display: flex;
            gap: 6px;
            justify-content: center;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            display: block;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-decoration: none;
            color: #2c3e50;
        }

        .pagination a:hover { background: #ecf0f1; }
        .pagination .active span { background: #2c3e50; color: #fff; border-color: #2c3e50; }
        .pagination .disabled span { color: #aaa; }

        .comment {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 12px;
        }

        .comment small { color: #888; }

        /* Выпадающий список уведомлений */
        .notifications-dropdown {
            position: relative;
            display: inline-block;
        }

        .notifications-dropdown summary {
            cursor: pointer;
            list-style: none;
            color: #fff;
            font-weight: bold;
        }

        .notifications-dropdown summary::-webkit-details-marker {
            display: none;
        }

        .notification-count {
            display: inline-block;
            background: #e74c3c;
            color: #fff;
            border-radius: 50%;
            padding: 1px 7px;
            font-size: 12px;
            margin-left: 4px;
        }

        .notifications-list {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 240px;
            max-width: 320px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px #0002;
            z-index: 1000;
            padding: 8px;
        }

        .notifications-list a {
            display: block;
            padding: 10px;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 5px;
            overflow-wrap: anywhere;
        }

        .notifications-list a:hover {
            background: #ecf0f1;
            text-decoration: none;
        }

        .notifications-list p {
            padding: 10px;
            color: #666;
        }
    </style>
</head>

<body>
    <header>
        <nav class="nav">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('articles.index') }}">Новости</a>

            @can('create', App\Models\Article::class)
                <a href="{{ route('articles.create') }}">Создать новость</a>
            @endcan

            @can('moderate-comments')
                <a href="{{ route('comments.moderation.index') }}">
                    Модерация комментариев
                </a>
            @endcan

            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>

            <span class="spacer"></span>

            @guest
                <a href="{{ route('register') }}">Регистрация</a>
                <a href="{{ route('login') }}">Вход</a>
            @endguest

            @auth
                {{-- Выпадающий список уведомлений --}}
                <details class="notifications-dropdown">
                    <summary>
                        Уведомления
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span class="notification-count">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </summary>

                    <div class="notifications-list">
                        @forelse (auth()->user()->unreadNotifications as $notification)
                            <a href="{{ route('notifications.open', $notification->id) }}">
                                {{ $notification->data['article_title'] ?? 'Новая статья' }}
                            </a>
                        @empty
                            <p>Нет новых уведомлений</p>
                        @endforelse
                    </div>
                </details>

                <span class="user">
                    {{ Auth::user()->name }}
                    ({{ Auth::user()->role?->title ?? 'без роли' }})
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="link-button">Выйти</button>
                </form>
            @endauth
        </nav>
    </header>

    {{-- Контейнер Vue для уведомлений --}}
    <div id="app"></div>

    <main>
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>Гусарова Ксения Сергеевна, группа 251-321</p>
    </footer>
</body>
</html>