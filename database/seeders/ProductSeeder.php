<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Product::truncate();
        Schema::enableForeignKeyConstraints();

        Product::create([
            'name' => "Elegant Red Long Sleeve Shirt",
            'description' => 'Stylish long-sleeve shirt in a rich red color, perfect for formal occasions.',
            'price' => 49.99,
            'image_url' => 'images/Elegant Red Long-Sleeve Shirt.png',
            'category' => 'men',
            'stock' => 50,
        ]);

        Product::create([
            'name' => "Men's Dri-FIT Fitness T-Shirt",
            'description' => 'Breathable fitness T-shirt with moisture-wicking technology.',
            'price' => 35.00,
            'image_url' => 'images/Men\'s Dri-FIT Fitness T-Shirt.png',
            'category' => 'men',
            'stock' => 80,
        ]);

        Product::create([
            'name' => "Men's Dri-FIT Short Sleeve Top",
            'description' => 'Lightweight short-sleeve top designed for active wear.',
            'price' => 30.00,
            'image_url' => 'images/Men\'s Dri-FIT Short-Sleeve Top.png',
            'category' => 'men',
            'stock' => 70,
        ]);

        Product::create([
            'name' => "Black Leather Bomber Jacket",
            'description' => 'Classic black leather jacket with a modern fit.',
            'price' => 129.99,
            'image_url' => 'images/black-leather-bomber-jacket.png',
            'category' => 'men',
            'stock' => 30,
        ]);

        Product::create([
            'name' => "Blue Floral Pattern Midi Dress",
            'description' => 'Elegant midi dress with a blue floral pattern, ideal for casual outings.',
            'price' => 59.99,
            'image_url' => 'images/Blue Floral Pattern Midi Dress.png',
            'category' => 'women',
            'stock' => 60,
        ]);

        Product::create([
            'name' => "Floral Midi Dress Model",
            'description' => 'Chic floral midi dress with a fitted design, perfect for summer.',
            'price' => 64.99,
            'image_url' => 'images/floral-midi-dress-model.png',
            'category' => 'women',
            'stock' => 50,
        ]);

        Product::create([
            'name' => "Red Shiny Blouse",
            'description' => 'Bold red shiny blouse with a bow detail, great for evening wear.',
            'price' => 45.00,
            'image_url' => 'images/Red Shiny Blouse.png',
            'category' => 'women',
            'stock' => 40,
        ]);

        Product::create([
            'name' => "Silky Green Shirt",
            'description' => 'Soft silky green shirt with a relaxed fit.',
            'price' => 39.99,
            'image_url' => 'images/Silky Green Shirt.png',
            'category' => 'women',
            'stock' => 55,
        ]);

        Product::create([
            'name' => "Model High-Waisted Jeans",
            'description' => 'High-waisted jeans with a comfortable stretch fit.',
            'price' => 79.99,
            'image_url' => 'images/model-high-waisted-jeans.png',
            'category' => 'women',
            'stock' => 65,
        ]);

        Product::create([
            'name' => "Folded Khaki Chinos",
            'description' => 'Casual khaki chinos with a folded hem design.',
            'price' => 54.99,
            'image_url' => 'images/folded-khaki-chinos.png',
            'category' => 'women',
            'stock' => 45,
        ]);
    }
}
