<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Work', 'color' => '#FF6B6B'],
            ['name' => 'Personal', 'color' => '#4ECDC4'],
            ['name' => 'Health', 'color' => '#45B7D1'],
            ['name' => 'Learning', 'color' => '#96CEB4'],
            ['name' => 'Finance', 'color' => '#FFEAA7'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}