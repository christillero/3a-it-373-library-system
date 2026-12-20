<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    private const LOAN_DAYS = 14;

    // Staff see their own loans, admins see everyone's
    public function index(Request $request)
    {
        $user = $request->user();

        $loans = Loan::with(['book', 'user'])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->orderByRaw('returned_at is not null')   // open loans first
            ->orderBy('due_at')
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function store(Request $request, Book $book)
    {
        if (! $book->isAvailable()) {
            return back()->with('error', 'Sorry, that book is already borrowed.');
        }

        Loan::create([
            'book_id'     => $book->id,
            'user_id'     => $request->user()->id,
            'borrowed_at' => now(),
            'due_at'      => now()->addDays(self::LOAN_DAYS),
        ]);

        return back()->with('success', "You borrowed \"{$book->title}\". Due in " . self::LOAN_DAYS . ' days.');
    }

    public function returnBook(Request $request, Loan $loan)
    {
        $user = $request->user();

        // only the borrower or an admin may return it
        if ($loan->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        if ($loan->returned_at !== null) {
            return back()->with('error', 'That book was already returned.');
        }

        $loan->update(['returned_at' => now()]);

        return back()->with('success', "\"{$loan->book->title}\" returned.");
    }
}
