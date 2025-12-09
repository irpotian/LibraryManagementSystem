<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Notification;
use App\Models\User;
use App\Models\Activity;
use App\Models\Announcement;

class DashboardController extends Controller
{
    // Admin dashboard
   public function admin()
{
    if (Auth::user()->role !== 'admin') abort(403);

    $users = User::all();
    $books = Book::all();
    $activities = Activity::with('user')->latest()->take(10)->get();

    // ✅ Summary metrics
    $totalBooks      = Book::count();
    $activeBorrowers = Borrow::where('status','Borrowed')->distinct('user_id')->count('user_id');
    $pendingRequests = Borrow::where('status','Pending')->count();
    $overdueBooks    = Borrow::where('status','Overdue')->count();

    return view('admin', compact(
        'users','books','activities',
        'totalBooks','activeBorrowers','pendingRequests','overdueBooks'
    ));

}
    public function viewStudent(User $user)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $activities = Borrow::with('book')->where('user_id',$user->id)->get();

        return view('admin.student-view', compact('user','activities'));
    }

    public function viewLibrarian(User $user)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $booksAdded = Book::where('created_by',$user->id)->get();

        return view('admin.librarian-view', compact('user','booksAdded'));
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        
        return redirect()->back()->with('success', 'User deleted successfully!');
    }

    // Librarian dashboard
   // ✅ LIBRARIAN DASHBOARD
public function librarian()
{
    if (Auth::user()->role !== 'librarian') abort(403);

    $booksCount    = Book::count();
    $borrowedCount = Borrow::where('status','Borrowed')->count();
    $overdueCount  = Borrow::where('status','Overdue')->count();
    $studentsCount = User::where('role','student')->count();

    $students = User::where('role','student')->get();

    // ✅ Books managed by this librarian
    $booksManaged = Book::where('created_by', Auth::id())->get();
    $booksManagedCount = $booksManaged->count();

    // ✅ Borrow requests (students only)
    $borrowRequests = Borrow::with(['user','book'])
        ->where('status','Pending')
        ->whereHas('user', fn($q) => $q->where('role','student'))
        ->get();

    // ✅ Overdue books (students only)
    $overdueBooks = Borrow::with(['user','book'])
        ->where('status','Overdue')
        ->whereHas('user', fn($q) => $q->where('role','student'))
        ->get();

    $books = Book::all();

    // ✅ Reports (Borrowed + Returned only)
    $validStatuses = ['Borrowed', 'Returned'];

    $topBook = Borrow::whereIn('status', $validStatuses)
        ->selectRaw('book_id, COUNT(*) as total')
        ->groupBy('book_id')
        ->orderByDesc('total')
        ->with('book')
        ->first();

    $topStudent = Borrow::whereIn('status', $validStatuses)
        ->selectRaw('user_id, COUNT(*) as total')
        ->groupBy('user_id')
        ->orderByDesc('total')
        ->with('user')
        ->first();

    $monthlyBorrows = Borrow::whereIn('status', $validStatuses)
        ->whereMonth('borrow_date', now()->month)
        ->count();

    $activities = Activity::with('user')->latest()->take(10)->get();
    $announcements = Announcement::latest()->get();

    return view('librarian', compact(
        'booksCount', 'borrowedCount', 'overdueCount', 'studentsCount',
        'books', 'students', 'borrowRequests', 'overdueBooks',
        'topBook', 'topStudent', 'monthlyBorrows', 'announcements',
        'booksManaged', 'booksManagedCount'
    ));
}



// ✅ LIBRARIAN ACCOUNT PAGE
public function librarianAccount()
{
    if (Auth::user()->role !== 'librarian') abort(403);

    // ✅ Books managed by this librarian
    $booksManaged = Book::where('created_by', Auth::id())->get();
    $booksManagedCount = $booksManaged->count();

    return view('librarian-account', compact(
        'booksManaged',
        'booksManagedCount'
    ));

}

    // Approve/Reject borrow
    public function approveBorrow(Borrow $borrow)
    {
        if (Auth::user()->role !== 'librarian') abort(403);

        $borrow->status = 'Borrowed';
        $borrow->borrow_date = now();
        $borrow->due_date = now()->addDays(7);
        $borrow->save();

        Activity::create([
            'user_id' => Auth::id(),
            'action'  => 'approved borrow',
            'details' => 'Book: '.$borrow->book->title.' for '.$borrow->user->name,
        ]);

        Notification::create([
    'user_id' => $borrow->user_id,
    'message' => 'Your borrow request for "' . $borrow->book->title . '" has been approved.',
]);

        return back()->with('success', 'Borrow request approved!');
    }

    public function rejectBorrow(Borrow $borrow)
    {
        if (Auth::user()->role !== 'librarian') abort(403);

        $borrow->status = 'Rejected';
        $borrow->save();

        Activity::create([
            'user_id' => Auth::id(),
            'action'  => 'rejected borrow',
            'details' => 'Book: '.$borrow->book->title.' for '.$borrow->user->name,
        ]);

        Notification::create([
    'user_id' => $borrow->user_id,
    'message' => 'Your borrow request for "' . $borrow->book->title . '" has been rejected.',
]);

        return back()->with('success', 'Borrow request rejected!');
    }

    // Student dashboard
public function student(Request $request)
{
    if (Auth::user()->role !== 'student') abort(403);

    // ✅ Books list + search + filter
    $books = Book::query()
        ->when($request->search, fn($q) => $q->where('title','like','%'.$request->search.'%')
                                           ->orWhere('author','like','%'.$request->search.'%'))
        ->when($request->category, fn($q) => $q->where('category',$request->category))
        ->get();

    // ✅ Borrowed books
    $borrowedBooks = Borrow::with('book')->where('user_id', Auth::id())->get();

    $borrowedCount = $borrowedBooks->count();
    $pendingCount  = $borrowedBooks->where('status','Pending')->count();
    $overdueCount  = $borrowedBooks->where('status','Overdue')->count();
    $rejectedCount = Borrow::where('user_id', Auth::id())
    ->where('status', 'Rejected')
    ->count();

    // ✅ Announcements
    $announcements = Announcement::latest()->get();

    // ✅ Notifications for student
    $notifications = Notification::where('user_id', Auth::id())
        ->latest()
        ->take(10)
        ->get();

    return view('student', [
        'books'         => $books,
        'borrowedBooks' => $borrowedBooks,
        'borrowedCount' => $borrowedCount,
        'pendingCount'  => $pendingCount,
        'overdueCount'  => $overdueCount,
        'rejectedCount' => $rejectedCount,
        'notifications' => $notifications,
        'announcements' => $announcements,
    ]);
}



// ✅ Student account
public function studentAccount()
{
    if (Auth::user()->role !== 'student') abort(403);

    $borrowedBooks = Borrow::with('book')->where('user_id', Auth::id())->get();

    return view('student-account', compact('borrowedBooks'));
}



// ✅ Borrow request
public function borrow(Book $book)
{
    $borrow = Borrow::create([
        'user_id'     => Auth::id(),
        'book_id'     => $book->id,
        'borrow_date' => now(),
        'due_date'    => now()->addDays(7),
        'status'      => 'Pending',
    ]);

    // ✅ Notification: Borrow request submitted
    Notification::create([
        'user_id' => Auth::id(),
        'message' => 'Your borrow request for "' . $book->title . '" has been submitted.',
    ]);

    Activity::create([
        'user_id' => Auth::id(),
        'action'  => 'borrowed',
        'details' => 'Book: '.$book->title,
    ]);

    return back()->with('success', 'Borrow request submitted!');
}



// ✅ Return book
public function return(Borrow $borrow)
{
    $borrow->status = 'Returned';
    $borrow->save();

    // ✅ Notification: Book returned
    Notification::create([
        'user_id' => $borrow->user_id,
        'message' => 'You have returned "' . $borrow->book->title . '".',
    ]);

    Activity::create([
        'user_id' => Auth::id(),
        'action'  => 'returned',
        'details' => 'Book: '.$borrow->book->title,
    ]);

    return back()->with('success', 'Book returned successfully!');
}

   // ✅ Add Book (Librarian Only)
public function storeBook(Request $request)
{
    if (Auth::user()->role !== 'librarian') abort(403);

    $request->validate([
        'title'    => 'required|string|max:255',
        'author'   => 'required|string|max:255',
        'category' => 'required|string',
        'cover'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $coverPath = null;
    if ($request->hasFile('cover')) {
        $coverPath = $request->file('cover')->store('covers', 'public');
    }

    $book = Book::create([
        'title'      => $request->title,
        'author'     => $request->author,
        'category'   => $request->category,
        'status'     => 'Available',
        'cover'      => $coverPath,
        'created_by' => Auth::id(),
    ]);

    Activity::create([
        'user_id' => Auth::id(),
        'action'  => 'added book',
        'details' => 'Book: '.$book->title,
    ]);

    return redirect()->back()->with('success', 'Book added successfully!');
}


// ✅ Edit Book Form (Librarian Only)
public function editBook(Book $book)
{
    if (Auth::user()->role !== 'librarian') abort(403);

    return view('books.edit', compact('book'));
}


// ✅ Update Book (Librarian Only)
public function updateBook(Request $request, Book $book)
{
    if (Auth::user()->role !== 'librarian') abort(403);

    $request->validate([
        'title'    => 'required|string|max:255',
        'author'   => 'required|string|max:255',
        'category' => 'required|string',
        'status'   => 'required|in:Available,Borrowed',
        'cover'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $coverPath = $book->cover;

    if ($request->hasFile('cover')) {
        $coverPath = $request->file('cover')->store('covers', 'public');
    }

    $book->update([
        'title'    => $request->title,
        'author'   => $request->author,
        'category' => $request->category,
        'status'   => $request->status,
        'cover'    => $coverPath,
    ]);

    Activity::create([
        'user_id' => Auth::id(),
        'action'  => 'edited book',
        'details' => 'Book: '.$book->title,
    ]);

    return redirect()->back()->with('success', 'Book updated successfully!');
}


// ✅ Delete Book (Librarian Only)
public function destroyBook(Book $book)
{
    if (Auth::user()->role !== 'librarian') abort(403);

    $book->delete();

    Activity::create([
        'user_id' => Auth::id(),
        'action'  => 'deleted book',
        'details' => 'Book: '.$book->title,
    ]);

    return redirect()->back()->with('success', 'Book deleted successfully!');
}

public function index()
{
    $usersCount = User::count();
    $booksCount = Book::count();
    $borrowsCount = Borrow::where('status', 'borrowed')->count();

    return view('admin.dashboard', compact('usersCount', 'booksCount', 'borrowsCount'));
}


public function storeAnnouncement(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    Announcement::create([
        'title' => $request->title,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Announcement posted!');
}

public function deleteAnnouncement(Announcement $announcement)
{
    $announcement->delete();
    return back()->with('success', 'Announcement deleted.');
}

}

