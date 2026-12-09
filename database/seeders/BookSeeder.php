<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password')]
        );

        $books = [
            ['The Library at the End of the Road', 'Fiction', 'Available'],
            ['A Map of Quiet Places', 'Fiction', 'Unavailable'],
            ['Everyday Budgeting for Beginners', 'Nonfiction', 'Available'],
            ['A Practical Guide to Urban Gardening', 'Nonfiction', 'Unavailable'],
            ['Introduction to Web Development', 'Academic', 'Available'],
            ['Fundamentals of Database Design', 'Academic', 'Unavailable'],
            ['Mia and the Missing Kite', "Children's Books", 'Available'],
            ['Counting Stars with Lolo', "Children's Books", 'Unavailable'],
        ];

        foreach ($books as $index => $book) {
            Book::create([
                'user_id' => $admin->id,
                'title' => $book[0],
                'author' => 'Author ' . ($index + 1), 
                'category' => $book[1],
                'unit_price' => rand(15, 100) + 0.99, 
                'description' => 'A wonderful book about ' . strtolower($book[0]) . '.',
                'availability_status' => $book[2],
            ]);
        }
    }
}