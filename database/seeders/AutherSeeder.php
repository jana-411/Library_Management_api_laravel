<?php

namespace Database\Seeders;

use App\Models\Auther;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AutherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Auther::insert([
            ['name' => 'Robert C. Martin'],
            ['name' => 'Martin Fowler'],
            ['name' => 'Thomas H. Cormen'],
            ['name' => 'Andrew S. Tanenbaum'],
            ['name' => 'Abraham Silberschatz'],
        ]);
    }
}
