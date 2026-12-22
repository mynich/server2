<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // роли и модератор
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);

        // читатели, новости и комментарии
        $readers = User::factory(5)->create();
        $articles = Article::factory(10)->create();

        Comment::factory(30)
            ->recycle($articles)
            ->recycle($readers)
            ->create();
    }
}
