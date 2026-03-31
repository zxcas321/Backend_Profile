<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Posts;
use App\Models\PostCategories;

class PostsFactory extends Factory
{
    protected $model = Posts::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'post_category_id' => PostCategories::factory(),
            'category_id' => 'news',
            'category_name' => $this->faker->word(),
            'banners' => [
                fake()->imageUrl(800, 400, 'business'),
                fake()->imageUrl(800, 400, 'tech'),
                fake()->imageUrl(800, 400, 'people'),
            ],
            'title' => $this->faker->sentence(5),
            'slug' => $this->faker->unique()->slug(),
            'body' => $this->faker->paragraph(5),
            'lang' => fake()->randomElement(['id', 'en']),
            'is_published' => $this->faker->boolean(),
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'description' => $this->faker->sentence(4),
            'attachment' => $this->faker->imageUrl(800, 600, 'documents', true, 'example'),
        ];
    }
}
