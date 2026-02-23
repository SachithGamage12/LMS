<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class BorrowingService
{
    /**
     * Get all borrowings with relations.
     *
     * @return Collection
     */
    public function getAllBorrowings(): Collection
    {
        return Borrowing::with(['user', 'book'])->get();
    }

    /**
     * Get borrowings for a specific user.
     */
    public function getUserBorrowings(User $user): Collection
    {
        return $user->borrowings()->with('book')->get();
    }

    /**
     * Borrow a book.
     *
     * @param User $user
     * @param Book $book
     * @param string $dueDate
     * @return Borrowing
     * @throws Exception
     */
    public function borrowBook(User $user, Book $book, string $dueDate): Borrowing
    {
        if ($book->available_copies < 1) {
            throw new Exception("Book is currently unavailable.");
        }

        // Decrement available copies
        $book->decrement('available_copies');

        return Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => $dueDate,
            'returned_at' => null,
        ]);
    }

    /**
     * Return a borrowed book.
     *
     * @param Borrowing $borrowing
     * @return bool
     * @throws Exception
     */
    public function returnBook(Borrowing $borrowing): bool
    {
        if ($borrowing->returned_at !== null) {
            throw new Exception("Book has already been returned.");
        }

        $borrowing->book->increment('available_copies');

        return $borrowing->update([
            'returned_at' => now(),
        ]);
    }
}
