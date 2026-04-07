<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the user's borrowings.
     */
    public function index(Request $request): View
    {
        $query = auth()->user()->borrowings()->with('book');

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(10);

        // Update overdue borrowings
        foreach ($borrowings as $borrowing) {
            if ($borrowing->status === 'borrowed') {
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
        }

        $activeBorrowings = auth()->user()->borrowings()
            ->whereIn('status', ['pending', 'borrowed'])
            ->count();

        $overdueBorrowings = auth()->user()->borrowings()
            ->where('status', 'overdue')
            ->count();

        $totalFines = auth()->user()->borrowings()
            ->where('status', 'overdue')
            ->sum('fine_amount');

        return view('user.borrowings.index', compact(
            'borrowings',
            'activeBorrowings',
            'overdueBorrowings',
            'totalFines'
        ));
    }

    /**
     * Show the form for creating a new borrowing.
     */
    public function create(Request $request): View
    {
        $books = Book::where('stock', '>', 0)->with(['copies' => function($q) {
            $q->where('status', 'available');
        }])->get();

        return view('user.borrowings.create', compact('books'));
    }

    /**
     * Store a newly created borrowing in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'book_copy_id' => 'required|exists:book_copies,id',
            'borrow_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $book = Book::findOrFail($request->book_id);
        $bookCopy = BookCopy::where('id', $request->book_copy_id)
            ->where('book_id', $book->id)
            ->where('status', 'available')
            ->first();

        if (!$bookCopy) {
            return redirect()->back()
                ->with('error', 'Buku dengan ISBN tersebut tidak tersedia.')
                ->withInput();
        }

        $existingBorrowing = $user->borrowings()
            ->where('book_id', $request->book_id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->exists();

        if ($existingBorrowing) {
            return redirect()->back()
                ->with('error', 'Anda sudah meminjam buku ini.')
                ->withInput();
        }

        $bookCopy->update(['status' => 'borrowed']);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'book_copy_id' => $bookCopy->id,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'status' => 'borrowed',
        ]);

        $book->decrement('stock');

        return redirect()->route('user.borrowings.index')
            ->with('success', 'Borrowing request submitted successfully. Please wait for admin approval.');
    }

    /**
     * Display the specified borrowing.
     */
    public function show(Borrowing $borrowing): View
    {
        // Ensure user can only view their own borrowings
        if ($borrowing->user_id !== auth()->id()) {
            abort(403);
        }

        $borrowing->load('book');

        // Calculate fine if overdue
        if ($borrowing->status === 'borrowed' || $borrowing->status === 'overdue') {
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

        return view('user.borrowings.show', compact('borrowing'));
    }

    /**
     * Cancel the specified borrowing.
     */
    public function cancel(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->user_id !== auth()->id()) {
            abort(403);
        }

        if ($borrowing->status !== 'pending') {
            return redirect()->route('user.borrowings.index')
                ->with('error', 'Only pending borrowings can be cancelled.');
        }

        if ($borrowing->bookCopy) {
            $borrowing->bookCopy->update(['status' => 'available']);
        }

        $borrowing->update(['status' => 'returned']);
        $borrowing->book->increment('stock');

        return redirect()->route('user.borrowings.index')
            ->with('success', 'Borrowing cancelled successfully.');
    }
}
