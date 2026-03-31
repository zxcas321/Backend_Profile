<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ContentInvestor;
use App\Models\InvestorCategories;

class ContentInvestorFactory extends Factory
{
    protected $model = ContentInvestor::class;

    public function definition(): array
    {
        return [
            'owned_id' => 1,
            'created_by' => $this->faker->name(),
            'updated_by' => null,
            'deleted_by' => null,
            'investor_category_id' => InvestorCategories::factory(),
            'lang' => $this->faker->randomElement(['id', 'en']),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(4),
            'cover_url' => $this->faker->imageUrl(640, 480, 'business', true),
            'file_url' => $this->faker->url(),
            'file_type' => $this->faker->randomElement(['pdf', 'docx', 'pptx']),
            'published_year' => $this->faker->year(),
            'investor_sub_category_id' => $this->faker->numberBetween(1, 10),
        ];
    }
}
