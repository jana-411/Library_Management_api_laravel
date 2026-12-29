<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\BorrowOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminBorrowController extends Controller
{

 private const NEXT_STATUSES = [
        'preparing' => ['preparing', 'sending'],
        'sending' => ['sending', 'recieved'],
        'recieved' => ['recieved'],
    ];
     public function borrows()
{
    $borrows = BorrowOrder::with([
        'user.profile',
        'books.auther'
    ])
        ->latest()
        ->get();

    return view('admin.borrows.index', compact('borrows'));
}
    public function showBorrow($borrowId)
{
    $borrow = BorrowOrder::with([
        'user.profile',
        'books.auther'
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
