<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Category;
use App\Models\Borrowing;
use App\Models\Announcement;
use App\Models\Log;

class AnggotaController extends Controller
{
    /**
     * Display the anggota dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $activeBorrowings = $user->borrowings()
            ->with('book')
            ->where('status', 'dipinjam')
            ->get();
            
        $recentAnnouncements = Announcement::latest()->take(3)->get();
        
        $membershipStatus = $user->membership;

        return view('anggota.dashboard', compact('activeBorrowings', 'recentAnnouncements', 'membershipStatus'));
    }

    /**
     * Display book catalog.
     */
    public function catalog(Request $request)
    {
        $query = Book::with('category');

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        $books = $query->get();
        $categories = Category::all();

        return view('anggota.catalog', compact('books', 'categories'));
    }

    /**
     * Request book borrowing.
     */
    public function requestBorrow(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);
        $user = Auth::user();

        // Check if book is available
        if (!$book->isAvailable()) {
            return back()->withErrors(['book_id' => 'Book is not available.']);
        }

        // Check if user has active membership
        if (!$user->membership || !$user->membership->isActive()) {
            return back()->withErrors(['membership' => 'Your membership is not active.']);
        }

        // Check if user already has this book
        $existingBorrow = Borrowing::where('user_id', $user->id)
            ->where('book_id', $request->book_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($existingBorrow) {
            return back()->withErrors(['book_id' => 'You already have this book.']);
        }

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(7), // Default 7 days
            'status' => 'dipinjam'
        ]);

        return back()->with('success', 'Book borrow request submitted successfully.');
    }

    /**
     * Display borrowing history.
     */
    public function history()
    {
        $user = Auth::user();
        $borrowings = $user->borrowings()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('anggota.history', compact('borrowings'));
    }

    /**
     * Request extension for borrowing.
     */
    public function requestExtension(Request $request, Borrowing $borrowing)
    {
        // Check if borrowing belongs to the user
        if ($borrowing->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if borrowing is still active
        if ($borrowing->status !== 'dipinjam') {
            return back()->withErrors(['extension' => 'Cannot extend returned book.']);
        }

        // Extend due date by 7 days
        $borrowing->update([
            'due_date' => now()->parse($borrowing->due_date)->addDays(7)
        ]);

        Log::create([
            'action' => 'Extended borrowing for: ' . $borrowing->book->title,
            'user_id' => Auth::id(),
            'timestamp' => now()
        ]);

        return back()->with('success', 'Borrowing extended successfully.');
    }

    /**
     * Display membership info.
     */
    public function membership()
    {
        $user = Auth::user();
        $membership = $user->membership;

        return view('anggota.membership', compact('membership'));
    }
}
