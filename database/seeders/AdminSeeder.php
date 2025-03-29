<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::create([
            'first_name' => fake()->firstName('male'),
            'last_name' => fake()->lastName('male'),
            'email' => 'admin@example.com',
            'password' => bcrypt(12345678),
        ]);

        $admin->assignRole('Super Admin');
    }
}
