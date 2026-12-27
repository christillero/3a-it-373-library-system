<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books'         => Book::count(),
            'categories'    => Category::count(),
            'users'         => User::count(),
            'active_loans'  => Loan::active()->count(),
            'overdue_loans' => Loan::overdue()->count(),
        ];

        $booksPerCategory = Category::withCount('books')
            ->orderByDesc('books_count')
            ->get();
        $uncategorized = Book::whereNull('category_id')->count();

        $overdueLoans = Loan::overdue()
            ->with(['book', 'user'])
            ->orderBy('due_at')
            ->get();

        $topBooks = Book::whereHas('loans')
            ->withCount('loans')
            ->orderByDesc('loans_count')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stats', 'booksPerCategory', 'uncategorized', 'overdueLoans', 'topBooks'
        ));
    }
}
