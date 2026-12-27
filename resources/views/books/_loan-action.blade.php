@php($loan = $book->activeLoan)
@if (! $loan)
    <form method="POST" action="{{ route('loans.store', $book) }}">
        @csrf
        <button type="submit">Borrow</button>
    </form>
@elseif (auth()->id() === $loan->user_id || auth()->user()->isAdmin())
    <form method="POST" action="{{ route('loans.return', $loan) }}">
        @csrf
        <button type="submit" class="secondary">Return</button>
    </form>
@endif
