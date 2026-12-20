@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <h1>Books</h1>
    <a href="{{ route('books.create') }}" role="button">Add Book</a>

    <form method="GET" action="{{ route('books.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author">

        <div class="grid">
            <select name="category" aria-label="Category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="availability" aria-label="Availability">
                <option value="">Any availability</option>
                <option value="available" @selected(request('availability') === 'available')>Available</option>
                <option value="borrowed" @selected(request('availability') === 'borrowed')>Borrowed</option>
            </select>

            <select name="sort" aria-label="Sort by">
                <option value="title_asc" @selected($sort === 'title_asc')>Title A-Z</option>
                <option value="title_desc" @selected($sort === 'title_desc')>Title Z-A</option>
                <option value="author_asc" @selected($sort === 'author_asc')>Author A-Z</option>
                <option value="year_desc" @selected($sort === 'year_desc')>Year (newest first)</option>
                <option value="year_asc" @selected($sort === 'year_asc')>Year (oldest first)</option>
                <option value="newest" @selected($sort === 'newest')>Recently added</option>
            </select>
        </div>

        <button type="submit">Apply</button>
        <a href="{{ route('books.index') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Year</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="60">
                        @endif
                    </td>

                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category?->name }}</td>
                    <td>{{ $book->year }}</td>
                    <td>
                        @if ($book->activeLoan)
                            @if ($book->activeLoan->isOverdue())
                                <strong>Overdue</strong>
                            @else
                                Borrowed
                            @endif
                            <small>(due {{ $book->activeLoan->due_at->format('M d') }})</small>
                        @else
                            Available
                        @endif
                    </td>
                    <td>
                        @include('books._loan-action', ['book' => $book])
                        <a href="{{ route('books.edit', $book) }}">Edit</a>
                        @if (auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        @endif

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No books match your filters.</td>
                </tr>
            @endforelse

        </tbody>
    </table>
    {{ $books->links('pagination::bootstrap-4') }}
@endsection
