<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // دسته‌بندی‌های مادر و زیرگروه‌ها
        $data = [
            'اسباب بازی و کودک' => [
                'بازی فکری',
                'عروسک',
            ],
            'ماگ' => [
                'تراول ماگ',
                'ماگ سرامیکی',
            ],
            'کیف' => [
                'کیف دوشی',
                'کیف کوله پشتی',
                'جامدادی',
            ],
            'اکسسوری مو و جاکلیدی' => [
                'کش مو',
                'گیره مو',
                'جاکلیدی',
            ],
            'لوازم التحریر' => [
                'لوازم اداری',
                'لوازم هنری',
                'دفتر و مداد',
            ],
        ];

        foreach ($data as $parentName => $children) {
            // ساخت دسته مادر (اگر وجود نداشته باشد)
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($parentName) . '-parent'],
                ['name' => $parentName, 'parent_id' => null]
            );

            // ساخت زیرگروه‌ها
            foreach ($children as $childName) {
                Category::firstOrCreate(
                    ['slug' => Str::slug($childName) . '-' . Str::random(4)],
                    ['name' => $childName, 'parent_id' => $parent->id]
                );
            }
        }
    }
}
