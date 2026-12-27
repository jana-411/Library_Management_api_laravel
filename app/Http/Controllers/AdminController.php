<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddBookRequest;
use App\Http\Requests\updateBookByAdminRequest;
use App\Models\Book;
use App\Models\BorrowOrder;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    /**
     * Status only moves forward, one step at a time. This stops stock from being
     * taken twice (sending -> preparing -> sending) or skipped.
     */

 public function updateBook($bookId, updateBookByAdminRequest $request)
{
    $book = Book::findOrFail($bookId);

    $data = $request->validated();

    $hasCategories = $request->has('categories_present');

    unset($data['categories_present']);

    $categories = $data['categories'] ?? [];
    unset($data['categories']);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
            ->store('books', 'public');
    } else {
        unset($data['image']);
    }

    DB::transaction(function () use ($book, $data, $categories, $hasCategories) {

        $book->update($data);

        if ($hasCategories) {
            $book->categories()->sync($categories);
        }
    });

    return redirect()
        ->route('admin.books.show', $book->id)
        ->with('success', 'Book updated successfully');
}


//كمان هي بتورجيني ال book مع ال category تبعه
public function editBook($bookId)
{
    $book = Book::with('categories')->findOrFail($bookId);

    $categories = Category::all();

    return view('admin.books.edit', compact('book', 'categories'));
}
    public function deleteBook($bookId)
{
    $book = Book::findOrFail($bookId);
    $book->categories()->detach();
    $book->delete();
    return redirect()
        ->route('admin.books.index')
        ->with('success', 'Book deleted successfully.');
}
    private const NEXT_STATUSES = [
        'preparing' => ['preparing', 'sending'],
        'sending' => ['sending', 'recieved'],
        'recieved' => ['recieved'],
    ];

    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $totalBorrows = BorrowOrder::count();
        $pendingBorrows = BorrowOrder::where('status', 'preparing')->count();

        return view('admin.dashboard', compact('totalBooks', 'totalUsers', 'totalBorrows', 'pendingBorrows'));
    }

    public function books(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $books = Book::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        return view('admin.books.index', compact('books', 'search'));
    }

    //show book with category
    public function showBook($bookId)
    {
        $book = Book::with('categories')->findOrFail($bookId);

        return view('admin.books.show', compact('book'));
    }

    public function createBook()
    {
        $categories = Category::orderBy('id')->get();

        return view('admin.books.create', compact('categories'));
    }

    public function storeBook(AddBookRequest $request)
{
    $data = $request->validated();

    $categories = $data['categories'];
    unset($data['categories']);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
            ->store('books', 'public');
    } else {
        $data['image'] = null;
    }

    DB::transaction(function () use ($data, $categories) {
        Book::create($data)->categories()->attach($categories);
    });

    return redirect()
        ->route('admin.books.index')
        ->with('success', 'Book added successfully.');
}
    public function users()
    {
        $users = User::with('profile')->get();

        return view('admin.users.index', compact('users'));
    }

  public function borrows()
{
    $borrows = BorrowOrder::with([
        'user.profile',
        'books'
    ])
        ->latest()
        ->get();

    return view('admin.borrows.index', compact('borrows'));
}
    public function showBorrow($borrowId)
{
    $borrow = BorrowOrder::with([
        'user.profile',
        'books'
    ])->findOrFail($borrowId);

    $allowedStatuses = $this->allowedStatuses($borrow->status);

    return view('admin.borrows.show', compact('borrow', 'allowedStatuses'));
}

    public function updateBorrow(Request $request, $borrowId)
    {
        $data = $request->validate([
            'status' => 'required_without:pay|in:preparing,sending,recieved',
            'pay' => 'required_without:status|in:paid,not_paid',
        ]);

        DB::transaction(function () use ($data, $borrowId) {
            // The row lock stops two simultaneous requests from both taking stock.
            $borrow = BorrowOrder::lockForUpdate()->findOrFail($borrowId);

            if (isset($data['status'])) {
                if (! in_array($data['status'], $this->allowedStatuses($borrow->status), true)) {
                    throw ValidationException::withMessages([
                        'status' => "The status cannot change from {$borrow->status} to {$data['status']}.",
                    ]);
                }

                if ($data['status'] === 'sending' && $borrow->status !== 'sending') {
                    $this->takeFromStock($borrow);
                }
            }

            $borrow->update($data);
        });

        return redirect()->route('admin.borrows.show', $borrowId)->with('success', 'Borrow request updated.');
    }

    private function allowedStatuses(?string $current): array
    {
        return self::NEXT_STATUSES[$current] ?? ['preparing', 'sending'];
    }

    /** Must run inside a transaction: any shortage rolls back the whole update. */
    private function takeFromStock(BorrowOrder $borrow): void
    {
        foreach ($borrow->books()->get()->countBy('id') as $bookId => $copies) {
            $book = Book::lockForUpdate()->findOrFail($bookId);

            if ($book->quantity < $copies) {
                throw ValidationException::withMessages([
                    'status' => "Not enough copies of \"{$book->name}\" to send this order.",
                ]);
            }

            $book->decrement('quantity', $copies);
        }
    }
}
