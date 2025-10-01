<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\Announcement;
use App\Models\Log;

class PetugasController extends Controller
{
    /**
     * Display the petugas dashboard.
     */
    public function dashboard()
    {
        $todayBorrowings = Borrowing::with(['user', 'book'])
            ->whereDate('borrow_date', today())
            ->get();
            
        $todayReturns = Borrowing::with(['user', 'book'])
            ->whereDate('return_date', today())
            ->get();

        $overdueBorrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'dipinjam')
            ->where('due_date', '<', now())
            ->get();

        $announcements = Announcement::latest()->take(5)->get();

        return view('petugas.dashboard', compact('todayBorrowings', 'todayReturns', 'overdueBorrowings', 'announcements'));
    }

    /**
     * Process book borrowing.
     */
    public function borrowing()
    {
        $books = Book::where('stock', '>', 0)->get();
        $users = User::where('role', 'anggota')->with('membership')->get();
        
        return view('petugas.borrowing', compact('books', 'users'));
    }

    public function processBorrowing(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'days' => 'required|integer|min:1|max:30',
        ]);

        $book = Book::findOrFail($request->book_id);
        $user = User::findOrFail($request->user_id);

        // Check if book is available
        if (!$book->isAvailable()) {
            return back()->withErrors(['book_id' => 'Book is not available.']);
        }

        // Check if user has active membership
        if (!$user->membership || !$user->membership->isActive()) {
            return back()->withErrors(['user_id' => 'User membership is not active.']);
        }

        Borrowing::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'borrow_date' => now(),
            'due_date' => now()->addDays($request->days),
            'status' => 'dipinjam'
        ]);

        Log::create([
            'action' => 'Book borrowed: ' . $book->title,
            'user_id' => Auth::id(),
            'timestamp' => now()
        ]);

        return redirect()->route('petugas.borrowing')->with('success', 'Book borrowed successfully.');
    }

    /**
     * Process book return.
     */
    public function returning()
    {
        $activeBorrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'dipinjam')
            ->get();

        return view('petugas.returning', compact('activeBorrowings'));
    }

    public function processReturn(Request $request, Borrowing $borrowing)
    {
        $borrowing->update([
            'return_date' => now(),
            'status' => $borrowing->isOverdue() ? 'terlambat' : 'dikembalikan'
        ]);

        Log::create([
            'action' => 'Book returned: ' . $borrowing->book->title,
            'user_id' => Auth::id(),
            'timestamp' => now()
        ]);

        return redirect()->route('petugas.returning')->with('success', 'Book returned successfully.');
    }

    /**
     * Manage announcements.
     */
    public function announcements()
    {
        $announcements = Announcement::latest()->get();
        return view('petugas.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Announcement::create($request->all());

        Log::create([
            'action' => 'Created announcement: ' . $request->title,
            'user_id' => Auth::id(),
            'timestamp' => now()
        ]);

        return redirect()->route('petugas.announcements')->with('success', 'Announcement created successfully.');
    }

    /**
     * Check member status.
     */
    public function memberStatus()
    {
        $members = User::where('role', 'anggota')->with(['membership', 'borrowings'])->get();
        return view('petugas.member-status', compact('members'));
    }
}
