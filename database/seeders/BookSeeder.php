<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::insert([
            [
                'name' => 'Clean Code',
                'auther_id' => 1,
                'price' => 25,
                'quantity' => 10,
                'description' => 'A book about clean programming'
            ],
            [
                'name' => 'Java Programming',
                'auther_id' => 1,
                'price' => 30,
                'quantity' => 15,
                'description' => 'Learn Java programming'
            ],
            [
                'name' => 'Database Systems',
                'auther_id' => 4,
                'price' => 40,
                'quantity' => 8,
                'description' => 'Introduction to databases'
            ],
            [
                'name' => 'Laravel Guide',
                'auther_id' => 4,
                'price' => 35,
                'quantity' => 12,
                'description' => 'Learn Laravel framework'
            ],
            [
                'name' => 'Python Basics',
                'auther_id' => 3,
                'price' => 20,
                'quantity' => 20,
                'description' => 'Learn Python'
            ],
            [
                'name' => 'C++ Programming',
                'auther_id' => 3,
                'price' => 45,
                'quantity' => 7,
                'description' => 'Learn C++'
            ],
            [
                'name' => 'Algorithms',
                'auther_id' => 2,
                'price' => 50,
                'quantity' => 5,
                'description' => 'Algorithms and data structures'
            ],
            [
                'name' => 'HTML and CSS',
                'auther_id' => 2,
                'price' => 15,
                'quantity' => 18,
                'description' => 'Learn web development'
            ],
            [
                'name' => 'Operating Systems',
                'auther_id' => 5,
                'price' => 55,
                'quantity' => 6,
                'description' => 'Operating system concepts'
            ],
            [
                'name' => 'Computer Networks',
                'auther_id' => 5,
                'price' => 40,
                'quantity' => 9,
                'description' => 'Learn computer networks'
            ],
        ]);
        $book = Book::where('name', 'Clean Code')->first();

        $book->categories()->attach([1, 2]);

        $book = Book::where('name', 'Java Programming')->first();

        $book->categories()->attach([4, 5]);

        $book = Book::where('name', 'Computer Networks')->first();

        $book->categories()->attach([3, 4]);

        $book = Book::where('name', 'Operating Systems')->first();

        $book->categories()->attach([1, 2]);
    }
}
