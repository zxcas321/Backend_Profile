<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PostCategories;

class PostCategoriesFactory extends Factory
{
    protected $model = PostCategories::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'lang' => $this->faker->randomElement(['id', 'en']),
            'title' => ucfirst($this->faker->word()),
        ];
    }
}
