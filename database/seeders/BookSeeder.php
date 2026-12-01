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
                'author' => 'Robert Martin',
                'price' => 25,
                'quantity' => 10,
                'description' => 'A book about clean programming'
            ],
            [
                'name' => 'Java Programming',
                'author' => 'John Smith',
                'price' => 30,
                'quantity' => 15,
                'description' => 'Learn Java programming'
            ],
            [
                'name' => 'Database Systems',
                'author' => 'Thomas Connolly',
                'price' => 40,
                'quantity' => 8,
                'description' => 'Introduction to databases'
            ],
            [
                'name' => 'Laravel Guide',
                'author' => 'Taylor Otwell',
                'price' => 35,
                'quantity' => 12,
                'description' => 'Learn Laravel framework'
            ],
            [
                'name' => 'Python Basics',
                'author' => 'Mark Lutz',
                'price' => 20,
                'quantity' => 20,
                'description' => 'Learn Python'
            ],
            [
                'name' => 'C++ Programming',
                'author' => 'Bjarne Stroustrup',
                'price' => 45,
                'quantity' => 7,
                'description' => 'Learn C++'
            ],
            [
                'name' => 'Algorithms',
                'author' => 'Robert Sedgewick',
                'price' => 50,
                'quantity' => 5,
                'description' => 'Algorithms and data structures'
            ],
            [
                'name' => 'HTML and CSS',
                'author' => 'Jon Duckett',
                'price' => 15,
                'quantity' => 18,
                'description' => 'Learn web development'
            ],
            [
                'name' => 'Operating Systems',
                'author' => 'Abraham Silberschatz',
                'price' => 55,
                'quantity' => 6,
                'description' => 'Operating system concepts'
            ],
            [
                'name' => 'Computer Networks',
                'author' => 'Andrew Tanenbaum',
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
