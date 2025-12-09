<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CSPC Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin:0; font-family:'Poppins',sans-serif; min-height:100vh; display:flex; justify-content:center; align-items:center;
               background:linear-gradient(135deg,#0A1A4F,#081232); position:relative; overflow:hidden; }
        .abstract-shape { position:absolute; top:-150px; left:-150px; width:500px; height:500px; background:rgba(51,102,255,0.2);
                          border-radius:50%; z-index:0; }
        .register-wrapper { position:relative; display:flex; width:90%; max-width:1000px; z-index:1; }
        .register-left { flex:1.2; color:white; padding:60px 40px; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; }
        .register-left .logo img { width:220px; height:220px; border-radius:50%; object-fit:cover; box-shadow:0 5px 20px rgba(0,0,0,0.3); }
        .register-right { flex:0.8; background:#fff; border-radius:15px; padding:50px 40px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
        .btn-register { background:#3366FF; color:#fff; border-radius:12px; }
        .btn-register:hover { background:#254eda; }
    </style>
</head>
<body>
    <div class="abstract-shape"></div>
    <div class="register-wrapper">
        <div class="register-left">
            <div class="logo">
                <img src="https://ircestem.cspc.edu.ph/wp-content/uploads/2022/06/Camarines_Sur_Polytechnic_Colleges_Logo-4-768x797.png" alt="Logo">
            </div>
            <h1>Camarines Sur Polytechnic Colleges</h1>
            <p>Join us and explore knowledge.</p>
        </div>

        <div class="register-right">
            <h2>Create Account</h2>
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation" required>
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select class="form-control" name="role" required>
                        <option value="student">Student</option>
                        <option value="librarian">Librarian</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-register w-100">Register</button>
            </form>

            <div class="signup-text mt-3">
                Already have an account? <a href="{{ route('login.show') }}">Login</a>
            </div>
        </div>
    </div>
</body>
</html>
