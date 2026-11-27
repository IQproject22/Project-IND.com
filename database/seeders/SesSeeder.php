<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
    {
         User::create([
            'id' => 3,
            'name'=> 'UMRI',
            'email'=> 'UMRI@gmail.com',
            'password'=> bcrypt('123'),
            'phone' => 0,
            'addres' => 'p'
        ]);



    }
}
