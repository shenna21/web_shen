<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
       Product::create([
        'name'=>'Laptop',
        'description'=>'A high-performance laptop.',
        'quantity'=>10,
        'price'=>45000,
       ]);
        Product::create([
        'name'=>'Mouse',
        'description'=>'Wireless mouse.',
        'quantity'=>25,
        'price'=>650,
       ])
         ;
          Product::create([
          'name'=>'Keyboard',
          'description'=>'Mechanical keyboard.',
          'quantity'=>15,
          'price'=>1200,
         ]);
         Product::create([
          'name'=>'Monitor',
          'description'=>'24-inch monitor.',
          'quantity'=>8,
          'price'=>8000,
         ]);    
         Product::create([
          'name'=>'Printer',
          'description'=>'All-in-one printer.',
          'quantity'=>5,
          'price'=>5000,
         ]);

       Product::factory()->count(15)->create();
        

    }
}
