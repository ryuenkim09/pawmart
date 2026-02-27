<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create some categories
        $categories = [
            'Food',
            'Toys',
            'Accessories',
            'Grooming',
        ];

        foreach ($categories as $name) {
            \App\Models\Category::factory()->create(['name' => $name, 'slug' => \Illuminate\Support\Str::slug($name)]);
        }

        // create some products
        $cats = \App\Models\Category::all();
        foreach ($cats as $cat) {
            \App\Models\Product::factory()->count(5)->create([
                'category_id' => $cat->id,
            ]);
        }
    }
}
