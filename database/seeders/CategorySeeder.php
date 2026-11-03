<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'កាហ្វេ',
            'description' => 'កាហ្វេគ្រប់ប្រភេទ',
        ]);

        Category::create([
            'name' => 'ភេសជ្ជៈ',
            'description' => 'ភេសជ្ជៈត្រជាក់ និងក្តៅ',
        ]);

        Category::create([
            'name' => 'តែ',
            'description' => 'តែមានរសជាតិជាច្រើន',
        ]);

        Category::create([
            'name' => 'នំ និងបង្អែម',
            'description' => 'នំ និងបង្អែមសម្រាប់ញ៉ាំជាមួយកាហ្វេ',
        ]);
    }
}