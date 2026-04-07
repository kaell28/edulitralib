<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();

        $activeBorrowings = $user->borrowings()
            ->whereIn('status', ['pending', 'borrowed'])
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentBorrowings = $user->borrowings()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $totalBorrowed = $user->borrowings()->count();
        $activeCount = $user->borrowings()->whereIn('status', ['pending', 'borrowed'])->count();
        $returnedCount = $user->borrowings()->where('status', 'returned')->count();
        $overdueCount = $user->borrowings()->where('status', 'overdue')->count();
        $totalFines = $user->borrowings()->where('status', 'overdue')->sum('fine_amount');

        // Update overdue borrowings
        $overdueBorrowings = $user->borrowings()
            ->where('status', 'borrowed')
            ->get();

        foreach ($overdueBorrowings as $borrowing) {
            $today = Carbon::today();
            $returnDate = Carbon::parse($borrowing->return_date);

            if ($today->gt($returnDate)) {
                $daysOverdue = $today->diffInDays($returnDate);
                $borrowing->update([
                    'status' => 'overdue',
                    'fine_amount' => $daysOverdue * 7000, // Rp7,000 per day
                ]);
            }
        }

        $recommendedBooks = Book::where('is_recommended', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->take(6)
            ->get();

        $latestBooks = Book::where('stock', '>', 0)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('user.dashboard', compact(
            'activeBorrowings',
            'recentBorrowings',
            'totalBorrowed',
            'activeCount',
            'returnedCount',
            'overdueCount',
            'totalFines',
            'recommendedBooks',
            'latestBooks'
        ));
    }
}
