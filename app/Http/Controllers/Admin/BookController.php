<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Show all books (Admin Dashboard)
    public function index()
    {
        $books = Book::all();
        return view('admin.dashboard', compact('books'));
    }

    // Show form to create book (optional kung gagamit ka ng modal)
    public function create()
    {
        return view('admin.books.create');
    }

    // Store new book
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'cover'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
        }

        Book::create([
            'title'    => $request->title,
            'author'   => $request->author,
            'category' => $request->category,
            'cover'    => $path,
            'status'   => 'Available',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Book added successfully!');
    }

    // Show edit form
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    // Update book
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'cover'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'status'   => 'required|in:Available,Borrowed',
        ]);

        $path = $book->cover;
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
        }

        $book->update([
            'title'    => $request->title,
            'author'   => $request->author,
            'category' => $request->category,
            'cover'    => $path,
            'status'   => $request->status,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Book updated successfully!');
    }

    // Delete book
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Book deleted successfully!');
    }
}
