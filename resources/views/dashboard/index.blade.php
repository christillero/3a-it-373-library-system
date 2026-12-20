@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Admin Dashboard</h1>

    <div class="grid">
        <article><strong>{{ $stats['books'] }}</strong><br>Books</article>
        <article><strong>{{ $stats['categories'] }}</strong><br>Categories</article>
        <article><strong>{{ $stats['users'] }}</strong><br>Users</article>
    </div>
    <div class="grid">
        <article><strong>{{ $stats['active_loans'] }}</strong><br>Books currently borrowed</article>
        <article><strong>{{ $stats['overdue_loans'] }}</strong><br>Overdue loans</article>
    </div>

    <h2>Overdue loans</h2>
    <table>
        <thead>
            <tr>
                <th>Book</th>
                <th>Borrower</th>
                <th>Due</th>
                <th>Days late</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($overdueLoans as $loan)
                <tr>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->due_at->format('M d, Y') }}</td>
                    <td>{{ (int) $loan->due_at->diffInDays(today(), true) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Nothing overdue.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="grid">
        <section>
            <h2>Books per category</h2>
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Books</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($booksPerCategory as $category)
                        <tr>
                            <td><a href="{{ route('books.index', ['category' => $category->id]) }}">{{ $category->name }}</a></td>
                            <td>{{ $category->books_count }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>Uncategorized</td>
                        <td>{{ $uncategorized }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Most borrowed books</h2>
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Times borrowed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topBooks as $book)
                        <tr>
                            <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                            <td>{{ $book->loans_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">No loans yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
