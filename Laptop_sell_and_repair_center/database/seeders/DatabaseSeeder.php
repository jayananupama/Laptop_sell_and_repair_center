<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\RepairService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@northstar.test'], [
            'name' => 'Northstar Admin',
            'phone' => '+91 800 123 4567',
            'role' => 'admin',
            'password' => 'ChangeMe123!',
        ]);

        $category = Category::firstOrCreate(['slug' => 'everyday-laptops'], ['name' => 'Everyday laptops']);
        $brandNames = ['Apple', 'Dell', 'Lenovo', 'HP', 'ASUS'];
        $brands = collect($brandNames)->mapWithKeys(fn ($name) => [$name => Brand::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name],
        )]);

        $products = [
            ['Apple', 'MacBook Air 13-inch M3', 'Apple M3 8-core', 16, 512, 134900, 8, '13.6-inch Liquid Retina', 'photo-1517336714731-489689fd1ca8', true],
            ['Dell', 'XPS 13 Plus', 'Intel Core Ultra 7', 16, 512, 129990, 6, '13.4-inch FHD+', 'photo-1496181133206-80ce9b88a853', true],
            ['Lenovo', 'ThinkPad X1 Carbon Gen 12', 'Intel Core Ultra 5', 16, 512, 142990, 5, '14-inch WUXGA', 'photo-1496181133206-80ce9b88a853', true],
            ['HP', 'Pavilion Plus 14', 'AMD Ryzen 7 8845HS', 16, 1_000, 84990, 9, '14-inch 2.8K OLED', 'photo-1517336714731-489689fd1ca8', false],
            ['ASUS', 'Zenbook 14 OLED', 'Intel Core Ultra 7', 16, 1_000, 99990, 7, '14-inch 3K OLED', 'photo-1496181133206-80ce9b88a853', true],
            ['Dell', 'Inspiron 14', 'Intel Core i5 13th Gen', 16, 512, 64990, 10, '14-inch FHD+', 'photo-1517336714731-489689fd1ca8', false],
            ['Lenovo', 'Yoga Slim 7', 'AMD Ryzen 7 8840HS', 16, 512, 78990, 4, '14-inch 2.8K OLED', 'photo-1496181133206-80ce9b88a853', false],
            ['HP', 'EliteBook 840 G11', 'Intel Core Ultra 5', 16, 512, 112990, 3, '14-inch WUXGA', 'photo-1517336714731-489689fd1ca8', false],
        ];

        foreach ($products as [$brand, $name, $processor, $ram, $storage, $price, $stock, $display, $image, $featured]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'brand_id' => $brands[$brand]->id,
                'category_id' => $category->id,
                'name' => $name,
                'description' => 'A thoughtfully selected laptop for focused work, creative projects, and everything in between. Carefully checked and ready for your everyday.',
                'processor' => $processor,
                'ram_gb' => $ram,
                'storage_gb' => $storage,
                'display' => $display,
                'price' => $price,
                'stock' => $stock,
                'image_url' => 'https://images.unsplash.com/'.$image.'?auto=format&fit=crop&w=1000&q=85',
                'featured' => $featured,
            ]);
        }

        $services = [
            ['Screen replacement', 'Careful screen diagnosis and replacement using quality-tested parts.', 499, 3],
            ['Battery & charging', 'Battery health checks, replacement, and charging port repairs.', 299, 2],
            ['Performance tune-up', 'A full system check, cleanup, and performance optimization.', 799, 2],
            ['Keyboard repair', 'Key and keyboard diagnostics with reliable repair options.', 399, 3],
        ];
        foreach ($services as [$name, $description, $price, $days]) {
            RepairService::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'description' => $description,
                'starting_price' => $price,
                'turnaround_days' => $days,
                'active' => true,
            ]);
        }
    }
}
