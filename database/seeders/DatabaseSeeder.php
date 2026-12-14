<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // کاربر مدیر
        User::create([
            'name'     => 'Admin',
            'email'    => 'shakeri894041@gmail.com',
            'password' => Hash::make('12345678'),
            'mobile'   => '09331560773',
            'status'   => 'active',
            'is_admin' => true,
        ]);

        // کاربر عادی تستی
        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(ProductSeeder::class);
        $this->call(\Database\Seeders\SettingSeeder::class);
    }
}
