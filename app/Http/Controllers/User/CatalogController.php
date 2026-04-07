<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the book catalog.
     */
    public function index(Request $request): View
    {
        $query = Book::with('category')->where('stock', '>', 0);

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('recommended') && $request->recommended) {
            $query->where('is_recommended', true);
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = Category::withCount('books')->orderBy('name')->get();
        $recommendedBooks = Book::where('is_recommended', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->take(6)
            ->get();

        return view('user.catalog.index', compact('books', 'categories', 'recommendedBooks'));
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book): View
    {
        $book->load('category');

        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        $hasBorrowed = false;
        if (auth()->check()) {
            $hasBorrowed = auth()->user()->borrowings()
                ->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'borrowed'])
                ->exists();
        }

        return view('user.catalog.show', compact('book', 'relatedBooks', 'hasBorrowed'));
    }
}
