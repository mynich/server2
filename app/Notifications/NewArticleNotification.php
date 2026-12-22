<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewArticleNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Article $article
    ) {}

    /**
     * Канал доставки уведомления.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Данные, которые сохранятся в базе.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'article_title' => $this->article->title,
        ];
    }
}