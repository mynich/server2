<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Добавить комментарий к статье (автор — текущий пользователь).
     */
    public function store(CommentRequest $request, Article $article)
    {
        Gate::authorize('create-comment');

       $article->comments()->create([
            'user_id' => $request->user()->id,
            'text' => $request->validated('text'),
            'is_approved' => false,
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('status', 'Комментарий отправлен и ожидает модерации.');
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        return view('comments.edit', ['comment' => $comment]);
    }

    public function update(CommentRequest $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $comment->update($request->validated());

        return redirect()->route('articles.show', $comment->article_id)->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $articleId = $comment->article_id;
        $comment->delete();

        return redirect()->route('articles.show', $articleId)->with('status', 'Комментарий удалён.');
    }
}
