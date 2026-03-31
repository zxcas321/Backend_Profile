<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ContentService;

class ContentServiceFactory extends Factory
{
    protected $model = ContentService::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'category' => $this->faker->randomElement(['finance', 'consulting', 'it', 'marketing']),
            'parent_id' => null,
            'lang' => $this->faker->randomElement(['id', 'en']),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
        ];
    }
}
