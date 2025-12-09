@extends('layout')

@section('content')

<style>
.librarian-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 10px;
    font-family: 'Inter', sans-serif;
}

.card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 18px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.user-name {
    font-size: 28px;
    font-weight: 700;
    color: #2d2d2d;
    margin-bottom: 5px;
}

.user-email {
    color: #6b6b6b;
    font-size: 14px;
    margin-bottom: 15px;
}

.role-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    text-transform: capitalize;
}

.role-badge.librarian {
    background: #ffe7c2;
    color: #b15b00;
}

.section-title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #2d2d2d;
}

.book-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.book-item {
    background: #f8f9fc;
    padding: 14px 18px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    margin-bottom: 12px;
}

.book-title {
    font-weight: 600;
    color: #333;
}

.book-author {
    font-size: 13px;
    color: #666;
}
</style>


<div class="librarian-container">

    {{-- LIBRARIAN CARD --}}
    <div class="card">
        <h3 class="user-name">{{ $user->name }}</h3>
        <p class="user-email">{{ $user->email }}</p>

        <span class="role-badge librarian">
            {{ ucfirst($user->role) }}
        </span>
    </div>

    {{-- BOOKS ADDED --}}
    <div class="card">
        <h5 class="section-title">Books Added</h5>

        @if($booksAdded->count())
            <ul class="book-list">
                @foreach($booksAdded as $book)
                    <li class="book-item">
                        <span class="book-title">{{ $book->title }}</span>
                        <br>
                        <span class="book-author">by {{ $book->author }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="no-activity">No books added.</p>
        @endif
    </div>

</div>

@endsection