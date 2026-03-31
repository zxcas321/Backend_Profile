<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ContentCompanyGovernances;

class ContentCompanyGovernancesFactory extends Factory
{
    protected $model = ContentCompanyGovernances::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'lang' => $this->faker->randomElement(['id', 'en']),
            'title' => $this->faker->sentence(5),
            'description' => $this->faker->paragraph(3),
        ];
    }
}
