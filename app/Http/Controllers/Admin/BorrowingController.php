<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the borrowings.
     */
    public function index(Request $request): View
    {
        $query = Borrowing::with(['user', 'book']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhereHas('book', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            });
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new borrowing.
     */
    public function create(): View
    {
        $users = User::where('role', 'user')->get();
        $books = Book::where('stock', '>', 0)->with(['copies' => function($q) {
            $q->where('status', 'available');
        }])->get();

        return view('admin.borrowings.create', compact('users', 'books'));
    }

    /**
     * Store a newly created borrowing in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'book_copy_id' => 'required|exists:book_copies,id',
            'borrow_date' => 'required|date',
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

        $bookCopy->update(['status' => 'borrowed']);

        Borrowing::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'book_copy_id' => $bookCopy->id,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'status' => 'pending',
        ]);

        $book->decrement('stock');

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Borrowing created successfully.');
    }

    /**
     * Display the specified borrowing.
     */
    public function show(Borrowing $borrowing): View
    {
        $borrowing->load(['user', 'book']);

        // Calculate fine if overdue
        if ($borrowing->status === 'borrowed' || $borrowing->status === 'overdue') {
            $today = Carbon::today();
            $returnDate = Carbon::parse($borrowing->return_date);

            if ($today->gt($returnDate)) {
                $daysOverdue = $today->diffInDays($returnDate);
                $fine = $daysOverdue * 7000; // Rp7,000 per day
                $borrowing->update([
                    'status' => 'overdue',
                    'fine_amount' => $fine,
                ]);
            }
        }

        return view('admin.borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified borrowing.
     */
    public function edit(Borrowing $borrowing): View
    {
        $borrowing->load(['user', 'book']);
        $users = User::where('role', 'user')->get();
        $books = Book::where('stock', '>', 0)->get();

        return view('admin.borrowings.edit', compact('borrowing', 'users', 'books'));
    }

    /**
     * Update the specified borrowing in storage.
     */
    public function update(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,borrowed,returned,overdue',
            'actual_return_date' => 'nullable|date',
        ]);

        $data = $request->only(['status']);

        if ($request->has('actual_return_date')) {
            $data['actual_return_date'] = $request->actual_return_date;
        }

        // Calculate fine if overdue
        if ($data['status'] === 'overdue' || ($borrowing->status === 'borrowed' && $data['status'] !== 'returned')) {
            $today = Carbon::today();
            $returnDate = Carbon::parse($borrowing->return_date);

            if ($today->gt($returnDate)) {
                $daysOverdue = $today->diffInDays($returnDate);
                $data['fine_amount'] = $daysOverdue * 7000; // Rp7,000 per day
            }
        }

        // If returning the book, increment stock
        if ($data['status'] === 'returned' && $borrowing->status !== 'returned') {
            $borrowing->book->increment('stock');
            $data['actual_return_date'] = $data['actual_return_date'] ?? Carbon::today()->toDateString();
        }

        $borrowing->update($data);

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Borrowing updated successfully.');
    }

    /**
     * Remove the specified borrowing from storage.
     */
    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        if (in_array($borrowing->status, ['pending', 'borrowed'])) {
            if ($borrowing->bookCopy) {
                $borrowing->bookCopy->update(['status' => 'available']);
            }
            $borrowing->book->increment('stock');
        }

        $borrowing->delete();

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Borrowing deleted successfully.');
    }

    /**
     * Approve the specified borrowing.
     */
    public function approve(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'pending') {
            return redirect()->route('admin.borrowings.index')
                ->with('error', 'Only pending borrowings can be approved.');
        }

        $borrowing->update(['status' => 'borrowed']);

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Borrowing approved successfully.');
    }

    /**
     * Mark the specified borrowing as returned.
     */
    public function return(Borrowing $borrowing): RedirectResponse
    {
        if (!in_array($borrowing->status, ['borrowed', 'overdue'])) {
            return redirect()->route('admin.borrowings.index')
                ->with('error', 'Only borrowed or overdue borrowings can be returned.');
        }

        $today = Carbon::today();
        $returnDate = Carbon::parse($borrowing->return_date);

        $data = [
            'status' => 'returned',
            'actual_return_date' => $today->toDateString(),
        ];

        // Calculate fine if overdue
        if ($today->gt($returnDate)) {
            $daysOverdue = $today->diffInDays($returnDate);
            $data['fine_amount'] = $daysOverdue * 7000; // Rp7,000 per day
        }

        $borrowing->update($data);

        if ($borrowing->bookCopy) {
            $borrowing->bookCopy->update(['status' => 'available']);
        }
        
        $borrowing->book->increment('stock');

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}
