<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Jana',
                'phone' => '0956678991',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'email' => 'janaedlbi@gmail@.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Ahmad',
                'phone' => '0992222222',
                'password' => Hash::make('12345678'),
                'role' => 'user',
                'email' => 'ahmad@gmail.com',

                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Lama',
                'phone' => '0993333333',
                'password' => Hash::make('12345678'),
                'role' => 'user',
                'email' => 'lama@gmail.com',

                'created_at' => now(),
                'updated_at' => now()
            ],


        ]);
    }
}
