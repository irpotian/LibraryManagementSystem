<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Library Management System')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2d9d5a8e4.js" crossorigin="anonymous"></script>

  <style>
    body {
      margin: 0;
      background-color: #f3f6fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      width: 220px;
      height: 100vh;
      background-color: #0b3b66;
      color: white;
      position: fixed;
      top: 80;
      left: 0;
      padding-top: 20px;
    }
    .sidebar .title {
      text-align: center;
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 25px;
    }
    .sidebar a {
    display: block;
    padding: 10px 15px;
    color: #fff;              /* kulay ng text */
    text-decoration: none;    /* tanggal underline */
    transition: background 0.3s, color 0.3s;
    text-align: center;
}

.sidebar a:hover {
    background: #495057;      /* kulay ng hover background */
    color: #ffc107;           /* kulay ng text kapag naka-hover */
}

    /* Profile card styling */
    .sidebar .profile-card {
      background-color: rgba(255,255,255,0.1);
      border-radius: 8px;
      padding: 15px;
      margin: 0 10px 20px 10px;
      text-align: center;
}
    .sidebar .profile-card img {
      border: 2px solid #fff;
    }
    .main-content {
      margin-left: 230px;
      padding: 25px;
    }
    .logout-btn {
      position: absolute;
      bottom: 20px;
      left: 20px;
      right: 20px;
    }
    .logout-btn a {
      display: block;
      width: 100%;
      text-align: center;
      background-color: #dc3545;
      color: white;
      padding: 10px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
    }
    .logout-btn a:hover {
      background-color: #bb2d3b;
    }
    .sidebar p{
        text-align: center;
        font-weight: bold;
        margin-bottom: 20px;
    }
    .content-area {
    padding: 25px;
    background: transparent !important;
}
    .flash-message {
        position: absolute;
        top: 150px; /* adjust mo kung gusto mo mas taas/baba */
        left: 50%;
        text-align: center;
        transform: translateX(-50%);
        font-weight: 600;
        font-size: 1rem;
        color: blue;
        z-index: 9999;
        text-shadow: 0 1px 3px rgba(0,0,0,0.4);
    }
</style>
</style>
  </style>
</head>

<body>
<div class="sidebar">
  <div class="title mb-4">Library Management</div>


  @if(Auth::check())
      @if(Auth::user()->role === 'student')

       <p> Student Dashboard</p>

          <!-- Student Profile Card -->
          <div class="profile-card">
              <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('images/default.jpg') }}" 
                   alt="Profile" class="rounded-circle mb-2" width="100" height="100">
              <h6 class="mb-0">{{ Auth::user()->name }}</h6>
              <small class="text-white-50">{{ Auth::user()->email }}</small>
              <div class="mt-2">
                  <span class="badge bg-light text-dark">{{ ucfirst(Auth::user()->role) }}</span>
              </div>
              <hr class="sidebar-divider">
          </div>

          <!-- Student Links -->
          <a href="{{ route('student.dashboard') }}" class="{{ Route::is('student.dashboard') ? 'active' : '' }}">
              <i class="fas fa-home me-2"></i> Dashboard
          </a>
        
          <a href="{{ route('student.account') }}" class="{{ Route::is('student.account') ? 'active' : '' }}">
              <i class="fas fa-id-card me-2"></i> My Account
          </a>

      @elseif(Auth::user()->role === 'librarian')

             <p> Librarian Dashboard</p>

             <!-- Librarian Profile Card -->
          <div class="profile-card">
              <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('images/default.jpg') }}" 
                   alt="Profile" class="rounded-circle mb-2" width="100" height="100">
              <h6 class="mb-0">{{ Auth::user()->name }}</h6>
              <small class="text-white-50">{{ Auth::user()->email }}</small>
              <div class="mt-2">
                  <span class="badge bg-light text-dark">{{ ucfirst(Auth::user()->role) }}</span>
              </div>
              <hr class="sidebar-divider">
          </div>

          <a href="{{ route('librarian.dashboard') }}" class="{{ Route::is('librarian.dashboard') ? 'active' : '' }}">
              <i class="fas fa-book-reader me-2"></i> Dashboard
          </a>

          <a href="{{ route('librarian.account') }}" class="{{ Route::is('librarian.account') ? 'active' : '' }}">
    <i class="fas fa-id-card me-2"></i> My Account
</a>

      @elseif(Auth::user()->role === 'admin')

           <p> Admin Dashboard</p>

           <!-- Admin Profile Card -->
          <div class="profile-card">
              <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('images/default.jpg') }}" 
                   alt="Profile" class="rounded-circle mb-2" width="100" height="100">
              <h6 class="mb-0">{{ Auth::user()->name }}</h6>
              <small class="text-white-50">{{ Auth::user()->email }}</small>
              <div class="mt-2">
                  <span class="badge bg-light text-dark">{{ ucfirst(Auth::user()->role) }}</span>
              </div>
              <hr class="sidebar-divider">
          </div>
           
          <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
              <i class="fas fa-user-shield me-2"></i> Dashboard
          </a>

          <a href="{{ route('admin.account') }}" class="{{ Route::is('admin.account') ? 'active' : '' }}">
              <i class="fas fa-id-card me-2"></i> My Account
          </a>
      @endif
  @endif

 <div class="logout-btn">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </button>
    </form>
</div>
</div>


<div class="main-content">
  <div class="contect-area">

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="flash-message text-center">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="flash-message text-center">
        {{ session('error') }}
    </div>
@endif

    {{-- Page content --}}
    @yield('content')

  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    setTimeout(() => {
        document.querySelectorAll('.flash-message').forEach(msg => {
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(() => msg.remove(), 500);
        });
    }, 2000);
</script>

</body>
</html>
