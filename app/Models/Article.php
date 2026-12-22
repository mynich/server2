<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
    ];

    protected static function booted(): void
    {
        // Основное удаление делает внешний ключ (cascadeOnDelete в миграции);
        // это страховка на случай, если ограничения внешних ключей в БД отключены.
        static::deleting(function (Article $article) {
            $article->comments()->delete();
        });
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
