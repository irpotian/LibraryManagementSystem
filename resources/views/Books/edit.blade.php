@extends('layout')

@section('content')
<div class="container mt-4">

    <h3>Edit Book</h3>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="{{ $book->category }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Available" {{ $book->status == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Borrowed" {{ $book->status == 'Borrowed' ? 'selected' : '' }}>Borrowed</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover (optional)</label>
            <input type="file" name="cover" class="form-control">
        </div>

        <button class="btn btn-primary">Update Book</button>
    </form>

</div>
@endsection