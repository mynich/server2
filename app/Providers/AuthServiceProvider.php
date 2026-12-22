<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Модератору разрешено всё: этот хук проверяется раньше остальных шлюзов и политик.
        // Для остальных возвращаем null — решение примут шлюзы и политики.
        Gate::before(function (User $user, string $ability) {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });

        // Добавлять комментарии может любой вошедший пользователь (читатель и модератор).
        Gate::define('create-comment', function (User $user) {
            return Response::allow();
        });

        // Редактировать и удалять комментарий может его автор (модератору можно всё — Gate::before).
        Gate::define('update-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id
                ? Response::allow()
                : Response::deny('Редактировать комментарий может только его автор или модератор.');
        });

        Gate::define('delete-comment', function (User $user, Comment $comment) {
            return $user->id === $comment->user_id
                ? Response::allow()
                : Response::deny('Удалить комментарий может только его автор или модератор.');
        });
        Gate::define('moderate-comments', function (User $user) {
            return $user->isModerator()
                ? Response::allow()
                : Response::deny('Модерировать комментарии может только модератор.');
        });
    }
}
