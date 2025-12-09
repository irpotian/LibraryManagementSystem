@extends('layout')

@section('title', 'Librarian Account')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm text-center mb-4">
            <div class="card-body">
                <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('images/default.jpg') }}"
                     alt="Profile" class="rounded-circle mb-3" width="120" height="120">

                <h4 class="mb-1">{{ Auth::user()->name }}</h4>
                <p class="text-muted mb-2">{{ Auth::user()->email }}</p>
                <span class="badge bg-info">{{ ucfirst(Auth::user()->role) }}</span>
                <hr>

                <form action="{{ route('student.uploadPhoto') }}" method="POST" enctype="multipart/form-data" class="mb-2">
                    @csrf
                    <input type="file" name="profile_photo" class="form-control form-control-sm" required>
                    <button type="submit" class="btn btn-outline-primary btn-sm mt-2">Upload Photo</button>
                </form>

                <form action="{{ route('student.removePhoto') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Remove Photo</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Librarian ID:</strong> {{ Auth::user()->id }}</p>
                <p><strong>Role:</strong> {{ ucfirst(Auth::user()->role) }}</p>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Books Managed</h5>
        <span class="badge bg-light text-success fs-6">
            {{ $booksManagedCount }}
        </span>
    </div>

    <div class="card-body">
        @if($booksManagedCount === 0)
            <p class="text-muted">No books managed yet.</p>
        @else
            <ul class="list-group">
                @foreach($booksManaged as $book)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <strong>{{ $book->title }}</strong>
                            <br>
                            <small class="text-muted">{{ $book->author }}</small>
                        </span>

                        <span class="badge bg-primary">{{ $book->status }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
    </div>
</div>
@endsection