@extends('layouts.app')
@section('title', auth()->user()->isAdmin() ? 'All Loans' : 'My Loans')
@section('content')
    <h1>{{ auth()->user()->isAdmin() ? 'All Loans' : 'My Loans' }}</h1>

    <table>
        <thead>
            <tr>
                <th>Book</th>
                @if (auth()->user()->isAdmin())
                    <th>Borrower</th>
                @endif
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td><a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
                    @if (auth()->user()->isAdmin())
                        <td>{{ $loan->user->name }}</td>
                    @endif
                    <td>{{ $loan->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $loan->due_at->format('M d, Y') }}</td>
                    <td>
                        @if ($loan->returned_at)
                            Returned {{ $loan->returned_at->format('M d, Y') }}
                        @elseif ($loan->isOverdue())
                            <strong>Overdue</strong>
                        @else
                            Borrowed
                        @endif
                    </td>
                    <td>
                        @if (! $loan->returned_at)
                            <form method="POST" action="{{ route('loans.return', $loan) }}">
                                @csrf
                                <button type="submit" class="secondary">Return</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No loans yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $loans->links('pagination::bootstrap-4') }}
@endsection
