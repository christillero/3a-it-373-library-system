@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="120">
    @endif

    <p>By {{ $book->author }}, {{ $book->year }}</p>
    @if ($book->category)
        <p>Category: {{ $book->category->name }}</p>
    @endif

    <p>
        @if ($book->activeLoan)
            Status: Borrowed, due {{ $book->activeLoan->due_at->format('M d, Y') }}
        @else
            Status: Available
        @endif
    </p>
    @include('books._loan-action', ['book' => $book])

    <a href="{{ route('books.edit', $book) }}">Edit this book</a>
@endsection
