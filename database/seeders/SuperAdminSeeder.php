<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['mobile' => '09331560773'],
            [
                'name' => 'مدیر اصلی فروشگاه',
                'email' => 'shakeri894041@gmail.com',
                'password' => 'Mhmmdhsn2003',
                'status' => 'active',
            ]
        );

        $user->assignRole('super_admin');
    }
}
