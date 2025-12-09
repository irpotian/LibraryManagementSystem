@extends('layout')

@section('title', 'Librarian Dashboard')

@section('content')
<div class="banner mb-4 p-4 text-center rounded shadow-sm"
     style="
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        border-radius: 12px;
     ">
    <h2 class="fw-bold mb-1" style="letter-spacing: 1px;">
        Librarian Dashboard
    </h2>
    <p class="mb-0" style="font-size: 1.1rem; opacity: 0.9;">
       Monitor students, manage books, and track borrowing activities.
    </p>
</div>
<!-- Quick Stats -->
<div class="row mb-4 text-center">
    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body">
        <h6>Total Books</h6><p class="fs-4 text-primary">{{ $booksCount }}</p>
    </div></div></div>
    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body">
        <h6>Borrowed</h6><p class="fs-4 text-danger">{{ $borrowedCount }}</p>
    </div></div></div>
    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body">
        <h6>Overdue</h6><p class="fs-4 text-warning">{{ $overdueCount }}</p>
    </div></div></div>
    <div class="col-md-3"><div class="card shadow-sm"><div class="card-body">
        <h6>Students</h6><p class="fs-4 text-success">{{ $studentsCount }}</p>
    </div></div></div>
</div>

<!-- Books Management -->
<div class="card-custom mb-4">
    <h5 class="mb-3">Books Management</h5>

    <!-- Add Book Button -->
   <button class="btn btn-primary btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#addBookModal"> Add Book</button>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

       <tbody>
                        @foreach($books as $book)
                        <tr>
                           <td>
    <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" style="width: 50px; height: auto;">
</td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->category }}</td>
                            <td>
                                <span class="badge {{ $book->status == 'Available' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($book->status) }}
                                </span>

                                
                            <td style="white-space: nowrap;">
  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">
      <i class="bi bi-pencil-square"></i> Edit
    </a>

    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book?')" style="margin: 0;">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-danger btn-sm">
        <i class="bi bi-trash"></i> Delete
      </button>
    </form>
  </div>
</td>
                        </tr>
                        @endforeach
                    </tbody>
    </table>
</div>


<!-- Tabs -->
<ul class="nav nav-tabs mb-3" id="librarianTabs">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#students">Students</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#requests">Borrow Requests</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#overdue">Overdue</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#reports">Reports</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#announcements">Announcements</a></li>
</ul>

<div class="tab-content">
    <!-- Student Accounts -->
    <div class="tab-pane fade show active" id="students">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">Student Accounts</div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Registered</th>
        <th>Last Activity</th>
    </tr>
</thead>

<tbody>
@foreach($students as $student)
<tr>
    <td>{{ $student->id }}</td>
    <td>{{ $student->name }}</td>

    {{-- Registered Date --}}
    <td>{{ $student->created_at->format('M d, Y') }}</td>

    {{-- Last Activity --}}
    <td>{{ $student->updated_at->diffForHumans() }}</td>
</tr>
@endforeach
</tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Announcements -->
<div class="tab-pane fade" id="announcements">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Announcements</span>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">
                + New Announcement
            </button>
        </div>

        <div class="card-body">
            @if($announcements->isEmpty())
                <p class="text-muted text-center">No announcements yet.</p>
            @else
                @foreach($announcements as $announcement)
                    <div class="alert alert-info d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $announcement->title }}</h6>
                            <p class="mb-0">{{ $announcement->message }}</p>
                            <small class="text-muted">Posted: {{ $announcement->created_at->diffForHumans() }}</small>
                        </div>

                        <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

    <!-- Borrow Requests -->
    <div class="tab-pane fade" id="requests">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">Borrow Requests</div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Borrow ID</th>
                            <th>Student</th>
                            <th>Book</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowRequests as $request)
                        <tr>
                            <td>BRW-{{ str_pad($request->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->book->title }}</td>
                            <td>{{ $request->borrow_date ? $request->borrow_date->format('Y-m-d') : '-' }}</td>
                            <td>{{ $request->due_date ? $request->due_date->format('Y-m-d') : '-' }}</td>
                            <td>
                                <span class="badge 
                                    @if($request->status === 'Pending') bg-warning text-dark
                                    @elseif($request->status === 'Borrowed') bg-info
                                    @elseif($request->status === 'Returned') bg-success
                                    @elseif($request->status === 'Rejected') bg-secondary
                                    @endif">
                                    {{ $request->status }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('librarian.borrow.approve',$request->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form action="{{ route('librarian.borrow.reject',$request->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted">No borrow requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="tab-pane fade" id="overdue">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-danger text-white">Overdue Books</div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead><tr><th>Borrow ID</th><th>Student</th><th>Book</th><th>Due Date</th><th>Days Overdue</th><th>Penalty</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach($overdueBooks as $borrow)
                        <tr>
                            <td>BRW-{{ str_pad($borrow->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $borrow->user->name }}</td>
                            <td>{{ $borrow->book->title }}</td>
                            <td>{{ $borrow->due_date }}</td>
                            <td>{{ now()->diffInDays($borrow->due_date) }}</td>
                            <td>₱{{ now()->diffInDays($borrow->due_date) * 10 }}</td>
                            <td><button class="btn btn-danger btn-sm">Send Reminder</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


        <!-- Reports -->
    <div class="tab-pane fade" id="reports">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">Reports & Analytics</div>
            <div class="card-body">
                <ul>
                    <li>Top Borrowed Book: <strong>{{ $topBook ? $topBook->book->title : 'N/A' }}</strong></li>
                    <li>Most Active Student: <strong>{{ $topStudent ? $topStudent->user->name : 'N/A' }}</strong></li>
                    <li>Monthly Borrows: <strong>{{ $monthlyBorrows }}</strong></li>
                </ul>
                <button onclick="window.location='{{ route('admin.reports.exportPdf') }}'" 
        class="btn btn-outline-secondary btn-sm">
    Export Report (PDF)
</button>
                    </div>
            </div>
    </div>
</div>


<!-- Add Book Modal -->
<div class="modal fade" id="addBookModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Add Book</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <input type="text" name="title" class="form-control mb-3 input-hover" placeholder="Title" required>
          <input type="text" name="author" class="form-control mb-3 input-hover" placeholder="Author" required>

          <select name="category" class="form-select mb-3 input-hover" required>
            <option>Fiction</option>
            <option>Science</option>
            <option>History</option>
            <option>General</option>
          </select>

          <!-- ✅ File Input with Preview -->
          <label class="form-label">Book Cover</label>
          <input type="file" name="cover" class="form-control mb-3 input-hover" accept="image/*" onchange="previewCover(event)">

          <!-- ✅ Image Preview Box -->
          <div class="text-center">
            <img id="coverPreview" src="#" alt="Cover Preview"
                 style="display:none; width:120px; height:auto; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success btn-hover">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ✅ JS for Real-Time Preview -->
<script>
function previewCover(event) {
    const output = document.getElementById('coverPreview');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.style.display = 'block';
}
</script>

<!-- Add Announcement Modal -->
<div class="modal fade" id="addAnnouncementModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('announcements.store') }}" method="POST" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">New Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="3" required></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Post Announcement</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* ✅ Hover effect for Quick Stats cards */
.row .card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.row .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    cursor: pointer;
}
</style>

@endsection