<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Support\Facades\Gate;

class CommentModerationController extends Controller
{
    // Список комментариев, ожидающих модерации
    public function index()
    {
        Gate::authorize('moderate-comments');

        $comments = Comment::with(['user', 'article'])
            ->where('is_approved', false)
            ->latest()
            ->get();

        return view('comments.moderation', compact('comments'));
    }

    // Одобрение комментария
    public function approve(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->update([
            'is_approved' => true,
        ]);

        return redirect()
            ->route('comments.moderation.index')
            ->with('status', 'Комментарий одобрен.');
    }

    // Отклонение комментария
    public function reject(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->delete();

        return redirect()
            ->route('comments.moderation.index')
            ->with('status', 'Комментарий отклонён и удалён.');
    }
}