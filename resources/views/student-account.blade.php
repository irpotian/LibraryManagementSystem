@extends('layout')

@section('title', 'My Account')

@section('content')
<div class="row">
    <!-- Profile + Upload -->
    <div class="col-md-4">
        <div class="card shadow-sm text-center mb-4">
            <div class="card-body">
                <!-- Current Profile Photo -->
                <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('images/default.jpg') }}" 
                     alt="Profile" class="rounded-circle mb-3" width="120" height="120">

                <h4 class="mb-1">{{ Auth::user()->name }}</h4>
                <p class="text-muted mb-2">{{ Auth::user()->email }}</p>
                <span class="badge bg-primary">{{ ucfirst(Auth::user()->role) }}</span>
                <hr>

                <!-- Upload Form -->
                <form action="{{ route('student.uploadPhoto') }}" method="POST" enctype="multipart/form-data" class="mb-2">
                    @csrf
                    <div class="mb-2">
                        <input type="file" name="profile_photo" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm">Upload Photo</button>
                </form>

                <!-- Remove Photo -->
                <form action="{{ route('student.removePhoto') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Remove Photo</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Account Information + Borrow History -->
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <p><i class="fas fa-user me-2 text-primary"></i><strong>Name:</strong> {{ Auth::user()->name }}</p>
                <p><i class="fas fa-envelope me-2 text-primary"></i><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><i class="fas fa-id-card me-2 text-primary"></i><strong>Student ID:</strong> {{ Auth::user()->id }}</p>
                <p><i class="fas fa-graduation-cap me-2 text-primary"></i><strong>Role:</strong> {{ ucfirst(Auth::user()->role) }}</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Borrow History</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Borrow ID</th>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowedBooks as $borrow)
                            <tr>
                                <td>BRW-{{ str_pad($borrow->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $borrow->book->title }}</td>
                                <td>{{ $borrow->borrow_date ? $borrow->borrow_date->format('Y-m-d') : '-' }}</td>
                                <td>{{ $borrow->due_date ? $borrow->due_date->format('Y-m-d') : '-' }}</td>
                                <td>
                                    @if($borrow->status === 'Pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($borrow->status === 'Borrowed')
                                        <span class="badge bg-info">Borrowed</span>
                                    @elseif($borrow->status === 'Returned')
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($borrow->status === 'Overdue')
                                        <span class="badge bg-danger">Overdue</span>
                                    @elseif($borrow->status === 'Rejected')
                                        <span class="badge bg-secondary">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No borrow history yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection