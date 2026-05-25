<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Customer Feedback', 'slug' => 'customer-feedback', 'description' => 'Customer satisfaction and feedback surveys', 'color' => '#6366f1'],
            ['name' => 'Employee Engagement', 'slug' => 'employee-engagement', 'description' => 'Employee satisfaction and engagement surveys', 'color' => '#10b981'],
            ['name' => 'Market Research', 'slug' => 'market-research', 'description' => 'Market research and consumer insights surveys', 'color' => '#f59e0b'],
            ['name' => 'Education', 'slug' => 'education', 'description' => 'Educational assessments and feedback', 'color' => '#ec4899'],
            ['name' => 'Healthcare', 'slug' => 'healthcare', 'description' => 'Healthcare patient satisfaction surveys', 'color' => '#06b6d4'],
            ['name' => 'Event Feedback', 'slug' => 'event-feedback', 'description' => 'Post-event feedback and evaluation', 'color' => '#8b5cf6'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
