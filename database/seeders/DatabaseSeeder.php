<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Default Student
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        // Sample Books
        Book::create([
            'title' => 'Science 101',
            'author' => 'John Doe',
            'category' => 'Science',
            'status' => 'Available',
        ]);

        Book::create([
            'title' => 'History of Asia',
            'author' => 'Jane Smith',
            'category' => 'History',
            'status' => 'Available',
        ]);
    }
}
