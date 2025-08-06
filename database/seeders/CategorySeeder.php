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
        $categories = [
            [
                'categories'      => 'Birthday',
                'status'    => '1',
            ],
            [
                'categories'      => 'Marriage',
                'status'    => '1',
            ],
            [
                'categories'      => 'engagement',
                'status'    => '1',
            ],
            [
                'categories'      => 'reception',
                'status'    => '1',
            ],
        ];

        foreach($categories as $category)
        {
            Category::create($category);
        }
    }
}
