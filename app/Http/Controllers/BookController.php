<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Models\Category;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // allowed sort options: key => [column, direction]
        $sorts = [
            'title_asc'  => ['title', 'asc'],
            'title_desc' => ['title', 'desc'],
            'author_asc' => ['author', 'asc'],
            'year_desc'  => ['year', 'desc'],
            'year_asc'   => ['year', 'asc'],
            'newest'     => ['created_at', 'desc'],
        ];
        $sort = (string) $request->query('sort', 'title_asc');
        if (! isset($sorts[$sort])) {
            $sort = 'title_asc';
        }
        [$column, $direction] = $sorts[$sort];

        $books = Book::with(['category', 'activeLoan'])
            ->when($request->search, function ($query, $search) {
                // grouped so the OR does not break the other filters
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($request->integer('category'), function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->query('availability') === 'available', function ($query) {
                $query->whereDoesntHave('activeLoan');
            })
            ->when($request->query('availability') === 'borrowed', function ($query) {
                $query->whereHas('activeLoan');
            })
            ->orderBy($column, $direction)
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories', 'sort'));
    }


    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }


    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }


    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }


    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
