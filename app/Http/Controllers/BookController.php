<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category');

        $books = Book::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ilike', "%{$search}%")
                        ->orWhere('author', 'ilike', "%{$search}%");
                });
            })
            ->when(in_array($category, Book::CATEGORIES, true), fn ($query) => $query->where('category', $category))
            ->orderBy('book_id')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Book::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('books.create', [
            'book' => new Book(),
            'categories' => Book::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $book = Book::create($this->validateBook($request));

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" created");
    }

    public function show(Book $book): View
    {
        $book->load(['borrowings' => fn ($q) => $q->with('member')->latest('borrow_date')]);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Book::CATEGORIES,
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $book->update($this->validateBook($request, $book));

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    public function destroy(Book $book): RedirectResponse
    {
        $title = $book->title;
        $book->delete(); // borrowings are removed by ON DELETE CASCADE

        return redirect()->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }

    private function validateBook(Request $request, ?Book $book = null): array
    {
        $maxYear = (int) date('Y');

        return $request->validate([
            'isbn' => [
                'required', 'string', 'max:20',
                Rule::unique('books', 'isbn')->ignore($book?->book_id, 'book_id'),
            ],
            'category' => ['required', Rule::in(Book::CATEGORIES)],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', "between:1900,{$maxYear}"],
            'copies_available' => ['required', 'integer', 'min:0', 'max:999'],
            'shelf' => ['nullable', 'string', 'max:20'],
        ], [
            'published_year.required' => 'The year field is required.',
            'published_year.integer' => "Must be 1900 to {$maxYear}.",
            'published_year.between' => "Must be 1900 to {$maxYear}.",
            'copies_available.required' => 'The copies field is required.',
            'copies_available.integer' => 'Copies must be a whole number.',
            'copies_available.min' => 'Copies cannot be negative.',
            'copies_available.max' => 'Copies cannot be more than 999.',
        ]);
    }
}
