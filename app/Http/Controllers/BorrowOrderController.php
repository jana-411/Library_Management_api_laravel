<?php

namespace App\Http\Controllers;

use App\Http\Requests\borrowRequest;
use App\Models\Book;
use App\Models\BorrowOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowOrderController extends Controller
{

    //borrow book by user
    public function OrderBooks(borrowRequest $request)
    {
        $data = $request->validated();
        $user = Auth::user();


        $availableBooks = [];
        $alreadyBorrowedBooks = [];
        $outOfStockBooks = [];

        foreach ($data['books'] as $book) {

            $alreadyBorrowed = $user->borrowOrders()
                ->whereHas('books', function ($query) use ($book) {
                    $query->where('books.id', $book['book_id'])
                        ->whereNull('order_book.returned_at');
                })
                ->exists();

            if ($alreadyBorrowed) {
                $alreadyBorrowedBooks[] = $book['book_id'];
                continue;
            }


            $bookModel = Book::find($book['book_id']);

            if ($bookModel->quantity <= 0) {
                $outOfStockBooks[] = $book['book_id'];
            } else {
                $availableBooks[] = $book;
            }
        }
        // إذا كل الكتب مستعارة سابقاً
        if (empty($availableBooks)) {
            return response()->json([
                'message' => 'No books available to borrow',
                'already_borrowed' => $alreadyBorrowedBooks,
                'out_of_stock' => $outOfStockBooks
            ], 422);
        }

        $bookIds = collect($availableBooks)->pluck('book_id');
        $totalAmount = Book::whereIn('id', $bookIds)->sum('price');

        // إنشاء الطلبية
        $order = $user->borrowOrders()->create([
            'address' => $data['address'],
            'total_amount' => $totalAmount,
            'pay' => 'not_paid'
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
            'total_amount' => $totalAmount,
            'pay' => $order->pay,
            'payment_method' => 'cash',
            'already_borrowed' => $alreadyBorrowedBooks,
            'out_of_stock' => $outOfStockBooks
        ], 201);
    }


    //return book by user
    public function returnBook(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'book_id' => 'required|exists:books,id',
        ]);

        $user = Auth::user();

        $order = $user->borrowOrders()->find($request->order_id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }
        $book = $order->books()
            ->where('books.id', $request->book_id)
            ->first();

        if (!$book) {
            return response()->json([
                'message' => 'Book not found in this order'
            ], 404);
        }
        if ($book->pivot->returned_at != null) {
            return response()->json([
                'message' => 'Book already returned'
            ], 422);
        }





        DB::transaction(function () use ($order, $book, $request) {

            $order->books()->updateExistingPivot($request->book_id, [
                'returned_at' => now()
            ]);

            $book->increment('quantity');
        });

        return response()->json([
            'message' => 'Book returned successfully'
        ]);
    }



    public function updateStatusByUser($orderId, Request $request)
    {
        $user = Auth::user();
        $data = $request->validate(['status' => 'required|in:preparing,sending,recieved']);

        $borrow =  $user->borrowOrders()->findOrFail($orderId);
        if ($borrow->status != 'sending' && $data['status'] == 'sending') {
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

    public function getBorrowHistoryByUser()
    {
        $borrow =  Auth::user()->borrowOrders()->with('books')->get();

        return response()->json($borrow, 200);
    }

    public function getPaymentStatuses()
    {
        return response()->json([
            'payment_statuses' => [
                'paid',
                'not_paid'
            ]
        ]);
    }
    public function getBorrowStatuses()
    {
        return response()->json([
            'statuses' => [
                'preparing',
                'sending',
                'recieved'
            ]
        ]);
    }
}
