<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ساخت دسته‌بندی‌ها (اگر وجود ندارند)
        $cat1 = Category::firstOrCreate(['slug' => 'fantasy-gifts'], ['name' => 'هدیه فانتزی']);
        $cat2 = Category::firstOrCreate(['slug' => 'stationery'], ['name' => 'لوازم‌التحریر']);
        $cat3 = Category::firstOrCreate(['slug' => 'postcards'], ['name' => 'کارت پستال']);

        $products = [
            ['name' => 'عروسک فانتزی تک‌شاخ', 'category_id' => $cat1->id, 'price' => 250000, 'stock' => 10],
            ['name' => 'دفتر یادداشت طرح ستاره', 'category_id' => $cat2->id, 'price' => 85000, 'stock' => 20],
            ['name' => 'کارت پستال دست‌ساز', 'category_id' => $cat3->id, 'price' => 45000, 'stock' => 50],
            ['name' => 'جعبه هدیه رنگی', 'category_id' => $cat1->id, 'price' => 120000, 'stock' => 15],
            ['name' => 'خودکار طرح ابر', 'category_id' => $cat2->id, 'price' => 30000, 'stock' => 100],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, [
                'slug' => Str::slug($p['name']) . '-' . Str::random(5),
                'description' => 'توضیحات نمونه برای ' . $p['name'],
            ]));
        }
    }
}
