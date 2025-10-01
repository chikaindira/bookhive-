<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\Membership;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();

        return view('admin.dashboard', compact('totalBooks', 'totalUsers', 'totalBorrowings', 'activeBorrowings'));
    }

    // Book Management
    public function books()
    {
        $books = Book::with('category')->get();
        $categories = Category::all();
        return view('admin.books', compact('books', 'categories'));
    }

    public function storeBook(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Book::create($request->all());

        return redirect()->route('admin.books')->with('success', 'Book created successfully.');
    }

    public function updateBook(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $book->update($request->all());

        return redirect()->route('admin.books')->with('success', 'Book updated successfully.');
    }

    public function destroyBook(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Book deleted successfully.');
    }

    // User Management
    public function users()
    {
        $users = User::where('role', '!=', 'admin')->with('membership')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:petugas,anggota',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'anggota') {
            Membership::create([
                'user_id' => $user->id,
                'valid_until' => now()->addYear(),
                'status' => 'active'
            ]);
        }

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function destroyUser(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users')->with('error', 'Cannot delete admin user.');
        }
        
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    // Categories
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
        ]);

        Category::create($request->all());

        return redirect()->route('admin.books')->with('success', 'Category created successfully.');
    }

    // Reports
    public function reports()
    {
        // Get this month's borrowings
        $monthlyBorrowings = Borrowing::with(['user', 'book'])
            ->whereMonth('borrow_date', now()->month)
            ->whereYear('borrow_date', now()->year)
            ->latest()
            ->get();

        // Get most popular books (most borrowed)
        $popularBooks = Book::withCount(['borrowings' => function($query) {
            $query->whereMonth('borrow_date', now()->month)
                  ->whereYear('borrow_date', now()->year);
        }])
        ->having('borrowings_count', '>', 0)
        ->orderBy('borrowings_count', 'desc')
        ->limit(5)
        ->get();

        return view('admin.reports', compact('monthlyBorrowings', 'popularBooks'));
    }

    // Logs Management
    public function logs(Request $request)
    {
        $query = \App\Models\Log::with('user')->latest();

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('activity_type')) {
            $query->where('activity_type', $request->activity_type);
        }

        $logs = $query->paginate(20)->appends($request->query());

        return view('admin.logs', compact('logs'));
    }

    public function clearLogs()
    {
        // Delete logs older than 30 days
        \App\Models\Log::where('created_at', '<', now()->subDays(30))->delete();

        return redirect()->route('admin.logs')->with('success', 'Old logs cleared successfully.');
    }

    // Settings Management
    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'max_borrow_days' => 'required|integer|min:1|max:30',
            'max_books_per_user' => 'required|integer|min:1|max:10',
            'fine_per_day' => 'required|integer|min:0',
            'membership_fee' => 'required|integer|min:0',
            'library_description' => 'nullable|string',
        ]);

        // In a real application, you would save these to a settings table
        // For now, we'll just redirect with success message
        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully.');
    }

    public function clearCache()
    {
        // Clear application cache
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');

        return response()->json(['success' => true, 'message' => 'Cache cleared successfully.']);
    }

    // Profile Management
    public function profile()
    {
        $recentActivities = \App\Models\Log::where('user_id', Auth::id())
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.profile', compact('recentActivities'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone', 'address']));

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('admin.profile')->with('success', 'Password changed successfully.');
    }
}
