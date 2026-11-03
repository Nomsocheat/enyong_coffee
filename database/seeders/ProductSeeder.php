<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $coffee = Category::where('name', 'កាហ្វេ')->first();

        $drink = Category::where('name', 'ភេសជ្ជៈ')->first();

        $tea = Category::where('name', 'តែ')->first();

        $dessert = Category::where('name', 'នំ និងបង្អែម')->first();

        Product::create([
            'category_id' => $coffee->id,
            'name' => 'កាហ្វេទឹកដោះគោ',
            'description' => 'កាហ្វេឈ្ងុយឆ្ងាញ់ លាយជាមួយទឹកដោះគោ',
            'price' => 8000,
            'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=700&q=80',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => $coffee->id,
            'name' => 'កាហ្វេទឹកកក',
            'description' => 'កាហ្វេត្រជាក់ ស្រស់ស្រាយ',
            'price' => 9000,
            'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => $coffee->id,
            'name' => 'ឡាតេ',
            'description' => 'ឡាតេមានរសជាតិទន់ និងឈ្ងុយ',
            'price' => 10000,
            'image' => 'https://images.unsplash.com/photo-1572449043416-55f4685c9bb7?auto=format&fit=crop&w=700&q=80',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => $drink->id,
            'name' => 'តែទឹកក្រូច',
            'description' => 'ភេសជ្ជៈស្រស់ស្រាយ',
            'price' => 7000,
            'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=700&q=80',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => $tea->id,
            'name' => 'តែបៃតង',
            'description' => 'តែបៃតងក្រអូប និងមានរសជាតិឆ្ងាញ់',
            'price' => 6000,
            'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=700&q=80',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => $dessert->id,
            'name' => 'នំខេក',
            'description' => 'នំខេកទន់ ឆ្ងាញ់ សាកសមជាមួយកាហ្វេ',
            'price' => 12000,
            'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=700&q=80',
            'is_available' => true,
        ]);
    }
}