<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\InvestorCategories;

class InvestorCategoriesFactory extends Factory
{
    protected $model = InvestorCategories::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'parent_id' => null,
            'lang' => $this->faker->randomElement(['id', 'en']),
            'title' => ucfirst($this->faker->word()),
        ];
    }
}
