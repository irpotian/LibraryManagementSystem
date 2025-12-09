@extends('layout')

@section('title', 'Student Dashboard')

@section('content')
<div class="banner mb-4 p-4 text-center rounded shadow-sm"
     style="
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: white;
        border-radius: 12px;
     ">
    <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">
        Student Dashboard
    </h2>
    <p class="mb-0" style="font-size: 1.1rem; opacity: 0.9;">
        Search, borrow, return, and manage your library books.
    </p>
</div>

<!-- Search and Filter Section -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Search and Filter Books</h5>
        <form class="row g-3" method="GET" action="{{ route('student.dashboard') }}">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by title or author" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <option value="Fiction" {{ request('category')=='Fiction'?'selected':'' }}>Fiction</option>
                    <option value="Science" {{ request('category')=='Science'?'selected':'' }}>Science</option>
                    <option value="History" {{ request('category')=='History'?'selected':'' }}>History</option>
                    <option value="General" {{ request('category')=='General'?'selected':'' }}>General</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<!-- Books Catalog -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Books Catalog</h5>
        <div class="row">
            @foreach($books as $book)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $book->cover ? asset('storage/'.$book->cover) : asset('images/default-book.png') }}" 
                         class="card-img-top" alt="{{ $book->title }}" style="height:200px; object-fit:cover;">
                    <div class="card-body">
                        <h6 class="card-title">{{ $book->title }}</h6>
                        <p class="text-muted">{{ $book->author }}</p>
                        <span class="badge bg-info">{{ $book->category }}</span>
                        <div class="mt-2">
                            @if($book->status == 'Available')
                                <form action="{{ route('student.borrow', $book->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm w-100">Borrow</button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm w-100" disabled>Borrowed</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Borrowed Books Section -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">My Borrowed Books</h5>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Borrow ID</th>
                    <th>Book Title</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowedBooks as $borrow)
                <tr>
                    <td>BRW-{{ str_pad($borrow->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $borrow->book->title }}</td>
                    <td>{{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->format('Y-m-d') : '-' }}</td>
                    <td>{{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->format('Y-m-d') : '-' }}</td>
                    <td>
                        <span class="badge
                            @if($borrow->status=='Pending') bg-warning text-dark
                            @elseif($borrow->status=='Borrowed') bg-info
                            @elseif($borrow->status=='Returned') bg-success
                            @elseif($borrow->status=='Overdue') bg-danger
                            @elseif($borrow->status=='Rejected') bg-secondary
                            @endif">
                            {{ $borrow->status }}
                        </span>
                    </td>
                    <td>
                        @if($borrow->status=='Borrowed')
                        <form action="{{ route('student.return', $borrow->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Return</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No borrowed books yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<!-- Notifications -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Notifications</h5>
        <ul class="list-group">
            @forelse($notifications as $note)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $note->message }}</span>
                    <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small>
                </li>
            @empty
                <li class="list-group-item text-muted text-center">No notifications yet.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-info text-white">Announcements</div>
    <div class="card-body">
        @foreach($announcements as $announcement)
            <div class="alert alert-primary">
                <h6>{{ $announcement->title }}</h6>
                <p>{{ $announcement->message }}</p>
                <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
            </div>
        @endforeach
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center shadow-sm stat-card">
            <div class="card-body">
                <h5 class="card-title">Books Borrowed</h5>
                <p class="display-6 text-primary">{{ $borrowedCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
       <div class="card text-center shadow-sm stat-card">
            <div class="card-body">
                <h5 class="card-title">Pending Requests</h5>
                <p class="display-6 text-warning">{{ $pendingCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm stat-card">
            <div class="card-body">
                <h5 class="card-title">Overdue Books</h5>
                <p class="display-6 text-danger">{{ $overdueCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
     <div class="card text-center shadow-sm stat-card">
            <div class="card-body">
                <h5 class="card-title">Rejected Requests</h5>
                <p class="display-6 text-secondary">{{ $rejectedCount }}</p>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    /* ✅ Hover effect for book cards */
.card.h-100 {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card.h-100:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    cursor: pointer;
}

/* ✅ Hover effect for Borrow button */
.btn-primary:hover {
    transform: scale(1.03);
    transition: 0.2s ease;
}

/* ✅ Hover highlight for Borrowed Books table rows */
.table tbody tr:hover {
    background-color: #f5f5f5;
    transition: 0.2s ease;
}
</style>

<script>
    setTimeout(() => {
        const flash = document.querySelector('.flash-message');
        if (flash) {
            flash.style.transition = "opacity 0.5s ease";
            flash.style.opacity = "0";
            setTimeout(() => flash.remove(), 500);
        }
    }, 2500); // 2.5 seconds
</script>

@endsection
