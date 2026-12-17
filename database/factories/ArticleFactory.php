<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-1 year');

        return [
            'title' => rtrim(fake()->sentence(6), '.'),
            'content' => fake()->paragraphs(4, true),
            // картинки из public/images; у части новостей картинки нет (поле nullable)
            'image' => fake()->optional(0.8)->randomElement(['preview.jpg', 'preview_2.jpg']),
            'created_at' => $date,
            'updated_at' => $date,
        ];
    }
}
