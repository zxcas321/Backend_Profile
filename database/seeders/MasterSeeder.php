<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\ContentService::factory()->count(20)->create();
        \App\Models\InvestorCategories::factory()->count(20)->create();
        \App\Models\ContentInvestor::factory()->count(20)->create();
        \App\Models\ContentCompanyGovernances::factory()->count(20)->create();
        \App\Models\PostCategories::factory()->count(20)->create();
        \App\Models\Posts::factory()->count(20)->create();
        \App\Models\ContentK3::factory()->count(20)->create();
    }
}
