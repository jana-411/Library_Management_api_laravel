<?php

namespace App\Http\Controllers;

use App\Http\Requests\borrowRequest;
use App\Models\BorrowOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowOrderController extends Controller
{
    public function OrderBooks(borrowRequest $request)
    {
        $data = $request->validated();
        $user = Auth::user();


        $availableBooks = [];
        $alreadyBorrowedBooks = [];

        foreach ($data['books'] as $book) {

            $alreadyBorrowed = $user->borrowOrders()
                ->whereHas('books', function ($query) use ($book) {
                    $query->where('books.id', $book['book_id']);
                })
                ->exists();

            if ($alreadyBorrowed) {
                $alreadyBorrowedBooks[] = $book['book_id'];
            } else {
                $availableBooks[] = $book;
            }
        }

        // إذا كل الكتب مستعارة سابقاً
        if (empty($availableBooks)) {
            return response()->json([
                'message' => 'All books are already borrowed',
                'already_borrowed' => $alreadyBorrowedBooks
            ], 422);
        }

        // إنشاء الطلبية
        $order = $user->borrowOrders()->create([
            'address' => $data['address']
        ]);

        // إضافة الكتب المتاحة فقط
        foreach ($availableBooks as $book) {
            $order->books()->attach($book['book_id'], [
                'return_date' => $book['return_date']
            ]);
        }

        return response()->json([
            'message' => 'Borrow order success',
            'order' => $order->load('books'),
            'already_borrowed' => $alreadyBorrowedBooks
        ], 201);
    }
    public function updateStatusByUser($bookId, Request $request)
    {
        $user = Auth::user();
        $data = $request->validate(['status' => 'required|in:preparing,sending,recieved']);

        $borrow =  $user->borrowOrders()->findOrFail($bookId);
        if ($data['status'] == 'sending') {
            foreach ($borrow->books as $book) {
                $book->decrement('quantity');
            }
        }
        $borrow->update($data);
        return response()->json([
            'message' => 'update success',
        ], 200);
    }
    public function updatePayAndStatusByAdmin($borrowId, Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'pay' => 'sometimes|in:paid,not_paid',
            'status' => 'sometimes|in:preparing,sending,recieved'
        ]);
        $borrow = BorrowOrder::findOrFail($borrowId);
        if ($data['status'] == 'sending' && $borrow->status != 'sending') {
            foreach ($borrow->books as $book) {
                $book->decrement('quantity');
            }
        }

        $borrow->update($data);
        return response()->json([
            'message' => 'update success',
        ], 200);
    }
    public function getUserBorrows()
    {
        $borrows = Auth::user()->borrowOrders()->get();
        return response()->json($borrows, 200);
    }
    public function getUserBorrowsByAdmin()
    {
        Auth::user();
        $borrows = BorrowOrder::with('user')->get();
        return response()->json($borrows, 200);
    }
    public function getBorrowHistoryByUser()
    {
        $borrow =  Auth::user()->borrowOrders()->with('books')->get();

        return response()->json($borrow, 200);
    }
    public function getBorrowHistoryByAdmin()
    {
        Auth::user();
        $borrowAll = BorrowOrder::with('books')->get();
        return response()->json($borrowAll, 200);
    }
}
