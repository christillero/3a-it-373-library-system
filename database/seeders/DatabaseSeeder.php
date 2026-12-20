<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Loan;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Staff Tester',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);


        $this->call([CategorySeeder::class, BookSeeder::class]);
        Book::factory()->count(50)->create();

        // sample loans so the loans page and dashboard have data
        $staff = User::where('email', 'staff@example.com')->first();
        $books = Book::orderBy('id')->take(3)->get();
        Loan::create([   // overdue
            'book_id' => $books[0]->id, 'user_id' => $staff->id,
            'borrowed_at' => now()->subDays(20), 'due_at' => now()->subDays(6),
        ]);
        Loan::create([   // borrowed, not yet due
            'book_id' => $books[1]->id, 'user_id' => $staff->id,
            'borrowed_at' => now()->subDays(2), 'due_at' => now()->addDays(12),
        ]);
        Loan::create([   // already returned
            'book_id' => $books[2]->id, 'user_id' => $staff->id,
            'borrowed_at' => now()->subDays(10), 'due_at' => now()->addDays(4),
            'returned_at' => now()->subDays(3),
        ]);
    }
}
