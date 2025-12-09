<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Models\User;
use App\Models\Book;
use App\Models\Borrow;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Student routes
Route::middleware('auth')->group(function() {
    Route::get('/student-dashboard', [DashboardController::class, 'student'])->name('student.dashboard');
    Route::post('/student/borrow/{book}', [DashboardController::class, 'borrow'])->name('student.borrow');
    Route::post('/student/return/{borrow}', [DashboardController::class, 'return'])->name('student.return');

    // ✅ Use controller method so $borrowedBooks is passed
    Route::get('/student-account', [DashboardController::class, 'studentAccount'])->name('student.account');

    Route::post('/student/upload-photo', [ProfileController::class, 'uploadPhoto'])->name('student.uploadPhoto');
    Route::post('/student/remove-photo', [ProfileController::class, 'removePhoto'])->name('student.removePhoto');
});

// Admin & Librarian routes
Route::middleware('auth')->group(function() {
    // Admin dashboard
    Route::get('/admin-dashboard', [DashboardController::class,'admin'])->name('admin.dashboard');
    Route::get('/admin/account', function () {
        return view('admin-account');
    })->name('admin.account');

    // Librarian dashboard
    Route::get('/librarian-dashboard', [DashboardController::class,'librarian'])->name('librarian.dashboard');
  Route::get('/librarian/account', [DashboardController::class, 'librarianAccount'])
    ->name('librarian.account');

    // Librarian dashboard tabs
    Route::get('/librarian/students', [DashboardController::class,'librarianStudents'])->name('librarian.students');
    Route::get('/librarian/requests', [DashboardController::class,'librarianRequests'])->name('librarian.requests');
    Route::get('/librarian/overdue', [DashboardController::class,'librarianOverdue'])->name('librarian.overdue');
    Route::get('/librarian/books', [DashboardController::class,'librarianBooks'])->name('librarian.books');
    Route::get('/librarian/reports', [DashboardController::class,'librarianReports'])->name('librarian.reports');

    // ✅ Borrow request approval/rejection
    Route::post('/librarian/borrow/{borrow}/approve', [DashboardController::class,'approveBorrow'])->name('librarian.borrow.approve');
    Route::post('/librarian/borrow/{borrow}/reject', [DashboardController::class,'rejectBorrow'])->name('librarian.borrow.reject');
    
    // Users
    Route::post('/admin/users', [DashboardController::class,'storeUser'])->name('admin.users.store');
    Route::delete('/admin/users/{user}', [DashboardController::class,'destroyUser'])->name('admin.users.destroy');

    // View student/librarian details
    Route::get('/admin/student/{user}', [DashboardController::class,'viewStudent'])->name('admin.student.view');
    Route::get('/admin/librarian/{user}', [DashboardController::class,'viewLibrarian'])->name('admin.librarian.view');

});

Route::get('/admin/reports/export-pdf', [ReportController::class, 'exportPdf'])
    ->name('admin.reports.exportPdf');

Route::get('/admin/account', function () {
    $usersCount = User::count();
    $booksCount = Book::count();
    $borrowsCount = Borrow::where('status', 'borrowed')->count();

    return view('admin-account', compact('usersCount', 'booksCount', 'borrowsCount'));
})->name('admin.account');

Route::get('/dashboard/stats', function () {
    return response()->json([
        'users' => User::count(),
        'books' => Book::count(),
        'borrows' => Borrow::where('status', 'borrowed')->count(),
    ]);
})->name('dashboard.stats');


Route::prefix('books')->group(function () {

    Route::post('/store', [DashboardController::class, 'storeBook'])->name('books.store');

    Route::get('/{book}/edit', [DashboardController::class, 'editBook'])->name('books.edit');

    Route::put('/{book}', [DashboardController::class, 'updateBook'])->name('books.update');

    Route::delete('/{book}', [DashboardController::class, 'destroyBook'])->name('books.destroy');

});

Route::post('/announcements/store', [DashboardController::class, 'storeAnnouncement'])
    ->name('announcements.store');

Route::delete('/announcements/{announcement}', [DashboardController::class, 'deleteAnnouncement'])
    ->name('announcements.destroy');
