<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\BorrowOrder;
use App\Models\User;


class AdminController extends Controller
{
    /**
     * Status only moves forward, one step at a time. This stops stock from being
     * taken twice (sending -> preparing -> sending) or skipped.
     */
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $totalBorrows = BorrowOrder::count();
        $pendingBorrows = BorrowOrder::where('status', 'preparing')->count();

        return view('admin.dashboard', compact('totalBooks', 'totalUsers', 'totalBorrows', 'pendingBorrows'));
    }

}
