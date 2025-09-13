<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::query()->delete();

        $data = [
            [
                'id' => 1,
                'name' => 'Test Category',
                'slug' => 'test-category',
                'description' => 'This is a test category',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Test Category 2',
                'slug' => 'test-category-2',
                'description' => 'This is a test category 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Test Category 3',
                'slug' => 'test-category-3',
                'description' => 'This is a test category 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Test Category 4',
                'slug' => 'test-category-4',
                'description' => 'This is a test category 4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Test Category 5',
                'slug' => 'test-category-5',
                'description' => 'This is a test category 5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Category::insert($data);
    }
}
