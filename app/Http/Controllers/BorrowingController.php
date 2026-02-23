<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Services\BorrowingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    /**
     * @var BorrowingService
     */
    protected $borrowingService;

    /**
     * BorrowingController constructor.
     *
     * @param BorrowingService $borrowingService
     */
    public function __construct(BorrowingService $borrowingService)
    {
        $this->borrowingService = $borrowingService;
    }

    /**
     * Display a listing of borrowings.
     *
     * @return View
     */
    public function index(): View
    {
        if (auth()->user()->role === 'admin') {
            $borrowings = $this->borrowingService->getAllBorrowings();
        } else {
            $borrowings = $this->borrowingService->getUserBorrowings(auth()->user());
        }

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new borrowing.
     *
     * @return View
     */
    public function create(): View
    {
        $books = Book::where('available_copies', '>', 0)->get();

        return view('borrowings.create', compact('books'));
    }

    /**
     * Store a borrowing.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'due_date' => ['required', 'date', 'after:today'],
        ]);

        $book = Book::findOrFail($request->input('book_id'));

        try {
            $this->borrowingService->borrowBook(
                auth()->user(),
                $book,
                $request->input('due_date')
            );
            return redirect()->route('borrowings.index')
                ->with('success', 'Book borrowed successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Return a borrowed book.
     *
     * @param Borrowing $borrowing
     * @return RedirectResponse
     */
    public function returnBook(Borrowing $borrowing): RedirectResponse
    {
        // Add authorisation to ensure user owns the borrowing or is admin
        if (auth()->user()->id !== $borrowing->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        try {
            $this->borrowingService->returnBook($borrowing);
            return redirect()->route('borrowings.index')
                ->with('success', 'Book returned successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}
