<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ContentK3;

class ContentK3Factory extends Factory
{
    protected $model = ContentK3::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'lang' => $this->faker->randomElement(['id', 'en']),
            'name' => $this->faker->sentence(3),
            'is_published' => $this->faker->boolean(),
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'sequence_number' => $this->faker->numberBetween(1, 100),
        ];
    }
}
