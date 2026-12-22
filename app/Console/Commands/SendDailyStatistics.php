<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Mail;

class SendDailyStatistics extends Command
{
    protected $signature = 'statistics:daily';

    protected $description = 'Отправка ежедневной статистики модераторам';

    public function handle(): int
    {
        // Количество просмотров статей за сегодня
        $viewsCount = ArticleView::whereDate('created_at', today())->count();

        // Количество новых комментариев за сегодня
        $commentsCount = Comment::whereDate('created_at', today())->count();

        // Получаем всех модераторов
        $moderators = User::whereHas('role', function ($query) {
        $query->where('name', Role::MODERATOR);
        })
        ->where('email', 'mynich.inst@mail.ru')
        ->get();

        if ($moderators->isEmpty()) {
            $this->warn('Модераторы не найдены.');
            return self::SUCCESS;
        }

        // Формируем текст статистики
        $message = "Статистика сайта за " . today()->format('d.m.Y') . "\n\n";
        $message .= "Просмотров статей: {$viewsCount}\n";
        $message .= "Новых комментариев: {$commentsCount}\n";

        // Отправляем письмо каждому модератору
        foreach ($moderators as $moderator) {
            Mail::raw($message, function ($mail) use ($moderator) {
                $mail->to($moderator->email)
                    ->subject('Ежедневная статистика сайта');
            });
        }

        $this->info('Статистика отправлена модераторам.');

        return self::SUCCESS;
    }
}
