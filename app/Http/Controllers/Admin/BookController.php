<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Display a listing of the books.
     */
    public function index(Request $request): View
    {
        $query = Book::with('category');

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%')
                  ->orWhereHas('copies', function ($q) use ($request) {
                      $q->where('isbn', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(10);
        $categories = Category::all();

        return view('admin.books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'required|string|max:20|unique:books,isbn',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'is_recommended' => 'boolean',
        ]);

        $data = $request->except('gambar');
        $data['is_recommended'] = $request->has('is_recommended');

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . uniqid() . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('uploads'), $gambarName);
            $data['gambar'] = $gambarName;
        }

        $book = Book::create($data);

        for ($i = 0; $i < $request->stock; $i++) {
            BookCopy::create([
                'book_id' => $book->id,
                'isbn' => $book->isbn . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'status' => 'available',
            ]);
        }

        return redirect()->route('admin.books.index')
            ->with('success', 'Book created successfully.');
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book): View
    {
        $book->load(['category', 'borrowings.user', 'copies.borrowings.user']);
        return view('admin.books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book): View
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'is_recommended' => 'boolean',
        ]);

        $data = $request->except('gambar');
        $data['is_recommended'] = $request->has('is_recommended');

        if ($request->hasFile('gambar')) {
            if ($book->gambar && file_exists(public_path('uploads/' . $book->gambar))) {
                unlink(public_path('uploads/' . $book->gambar));
            }

            $gambar = $request->file('gambar');
            $gambarName = time() . '_' . uniqid() . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('uploads'), $gambarName);
            $data['gambar'] = $gambarName;
        }

        $book->update($data);

        $currentCopies = $book->copies()->count();
        $newStock = $request->stock;

        if ($newStock > $currentCopies) {
            for ($i = $currentCopies; $i < $newStock; $i++) {
                BookCopy::create([
                    'book_id' => $book->id,
                    'isbn' => $book->isbn . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                    'status' => 'available',
                ]);
            }
        } elseif ($newStock < $currentCopies) {
            $copiesToDelete = $book->copies()->where('status', 'available')->take($currentCopies - $newStock)->get();
            foreach ($copiesToDelete as $copy) {
                $copy->delete();
            }
        }

        return redirect()->route('admin.books.index')
            ->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified book from storage.
     */
    public function destroy(Book $book): RedirectResponse
    {
        // Delete gambar if exists
        if ($book->gambar && file_exists(public_path('uploads/' . $book->gambar))) {
            unlink(public_path('uploads/' . $book->gambar));
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
