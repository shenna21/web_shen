<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First create admin user
        $this->call(AdminUserSeeder::class);
        
        // Then create products
        $this->call(ProductSeeder::class);
    }
}