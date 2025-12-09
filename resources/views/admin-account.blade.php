@extends('layout')

@section('title', 'Admin Account')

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
                <span class="badge bg-danger">{{ ucfirst(Auth::user()->role) }}</span>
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

    <!-- Account Information + Management Overview -->
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <p><i class="fas fa-user-shield me-2 text-primary"></i><strong>Name:</strong> {{ Auth::user()->name }}</p>
                <p><i class="fas fa-envelope me-2 text-primary"></i><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><i class="fas fa-id-card me-2 text-primary"></i><strong>Admin ID:</strong> {{ Auth::user()->id }}</p>
                <p><i class="fas fa-user-tag me-2 text-primary"></i><strong>Role:</strong> {{ ucfirst(Auth::user()->role) }}</p>
            </div>
        </div>

        <!-- Management Overview -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Management Overview</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Total</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
    <tr>
        <td><i class="fas fa-users me-2 text-primary"></i> Users</td>
        <td id="usersCount">{{ $usersCount }}</td>
        <td>{{ now()->toDateString() }}</td>
    </tr>

    <tr>
        <td><i class="fas fa-book me-2 text-primary"></i> Books</td>
        <td id="booksCount">{{ $booksCount }}</td>
        <td>{{ now()->toDateString() }}</td>
    </tr>

    <tr>
        <td><i class="fas fa-handshake me-2 text-primary"></i> Active Borrows</td>
        <td id="borrowsCount">{{ $borrowsCount }}</td>
        <td>{{ now()->toDateString() }}</td>
    </tr>
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
setInterval(() => {
    fetch("{{ route('dashboard.stats') }}")
        .then(res => res.json())
        .then(data => {
            document.getElementById('usersCount').innerText = data.users;
            document.getElementById('booksCount').innerText = data.books;
            document.getElementById('borrowsCount').innerText = data.borrows;
        });
}, 5000);
</script>

@endsection