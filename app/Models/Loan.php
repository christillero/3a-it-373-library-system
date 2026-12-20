<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['book_id', 'user_id', 'borrowed_at', 'due_at', 'returned_at'];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_at'      => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Loans that have not been returned yet
    public function scopeActive($query)
    {
        return $query->whereNull('returned_at');
    }

    // Not returned and past the due date
    public function scopeOverdue($query)
    {
        return $query->whereNull('returned_at')
            ->whereDate('due_at', '<', now()->toDateString());
    }

    public function isOverdue(): bool
    {
        return $this->returned_at === null && $this->due_at->lt(today());
    }
}
