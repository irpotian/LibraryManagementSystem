@extends('layout')

@section('content')
<div class="banner mb-4 text-center">
    <h2 style="font-size: 2rem; font-weight: 700;">Administrator Dashboard</h2>
    <p style="font-size: 1rem; color: black;">Manage accounts, books, and system activities.</p>
</div>


<style>
  /* Card hover */
.card-custom, .card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card-custom:hover, .card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

/* Input hover */
.input-hover:focus {
  border-color: #198754; /* Bootstrap green */
  box-shadow: 0 0 0 0.2rem rgba(25,135,84,.25);
}

/* Button hover */
.btn-hover {
  transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-hover:hover {
  background-color: #157347; /* darker green */
  transform: scale(1.05);
}

.summary-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  border-left: 5px solid #198754; /* green accent */
}
.summary-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}
.summary-card h6 {
  font-weight: 600;
  color: #555;
}
.summary-card p {
  color: #198754;
}

.btn-custom {
  background-color: #28a745;       /* base green */
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 14px;
  font-weight: 600;
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

.btn-custom:hover {
  background-color: #218838;       /* darker green on hover */
  box-shadow: 0 4px 12px rgba(33,136,56,0.4); /* soft glow */
}

.btn-custom:focus {
  outline: none;
  box-shadow: 0 0 0 0.2rem rgba(40,167,69,.5);
}
.banner {
    padding: 1.5rem;
    text-align: center;
    border-radius: 12px;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.banner {
    padding: 1.5rem;
    text-align: center;
    border-radius: 12px;
    background: linear-gradient(135deg, #3a7bd5, #3a6073); /* blue to dark purple */
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>

<!-- Accounts Management -->
<div class="card-custom mb-4">
    <h5 class="mb-3">Accounts Management</h5>

    <!-- Students Table -->
    <h6 class="mb-2">Students</h6>
    <table class="table table-bordered table-striped align-middle mb-4">
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Role</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users->where('role','student') as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ ucfirst($student->role) }}</td>
            <td>
                <a href="{{ route('admin.student.view',$student->id) }}" class="btn btn-info btn-sm">View</a>
                <form action="{{ route('admin.users.destroy',$student->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Librarians Table -->
    <h6 class="mb-2">Librarians</h6>
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Role</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users->where('role','librarian') as $librarian)
        <tr>
            <td>{{ $librarian->name }}</td>
            <td>{{ $librarian->email }}</td>
            <td>{{ ucfirst($librarian->role) }}</td>
            <td>
                <a href="{{ route('admin.librarian.view',$librarian->id) }}" class="btn btn-info btn-sm">View</a>
                <form action="{{ route('admin.users.destroy',$librarian->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>


<div class="card shadow-sm mb-4">
  <div class="card-header bg-dark text-white">System Activities</div>
  <div class="card-body">
    <ul class="list-group">
      @foreach($activities as $activity)
        <li class="list-group-item">
          {{ $activity->user ? $activity->user->name : 'System' }}
          {{ $activity->action }} {{ $activity->details }}
          <small class="text-muted">({{ $activity->created_at->diffForHumans() }})</small>
        </li>
      @endforeach
    </ul>
  </div>
</div>

<!-- Summary -->
<div class="card-custom mb-4">
    <h5 class="mb-3">System Summary</h5>
    <div class="row text-center">
       <div class="col-md-3 mb-3">
  <div class="card p-3 summary-card">
  <h6><i class="bi bi-book"></i> Total Books</h6>
    <p class="fs-4 fw-bold">{{ $totalBooks }}</p>
  </div>
</div>
<div class="col-md-3 mb-3">
  <div class="card p-3 summary-card">
   <h6><i class="bi bi-people"></i> Active Borrowers</h6>
    <p class="fs-4 fw-bold">{{ $activeBorrowers }}</p>
  </div>
</div>
<div class="col-md-3 mb-3">
  <div class="card p-3 summary-card">
   <h6><i class="bi bi-book"></i> Pending Requests</h6>
    <p class="fs-4 fw-bold">{{ $pendingRequests }}</p>
  </div>
</div>
<div class="col-md-3 mb-3">
  <div class="card p-3 summary-card">
    <h6><i class="bi bi-book"></i> Overdue Books</h6>
    <p class="fs-4 fw-bold">{{ $overdueBooks }}</p>
  </div>
</div>
    </div>
</div>



@endsection