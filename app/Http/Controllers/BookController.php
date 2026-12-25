<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddBookRequest;
use App\Http\Requests\BorrowBookRequest;
use App\Http\Requests\SearchBookRequest;
use App\Http\Requests\updateBookByAdminRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class BookController extends Controller
{
    //searches
    public function searchBookByName(SearchBookRequest $request)
    {
        Auth::user();
        $nameValidated = $request->validated()['name'];
        $books = Book::where('name', 'LIKE', '%' . $nameValidated . '%')->get();
        return response()->json($books, 200);
    }

    public function searchBookByAuthor(Request $request)
    {
        $validatedData = $request->validate([
            'author' => 'string|required'
        ]);
        Auth::user();
        $auther = $validatedData['author'];
        $books = Book::where('author', 'LIKE', '%' . $auther . '%')->get();
        return response()->json($books, 200);
    }

    public function searchBookByCategory($CategoryId)
    {
        $books = Category::findorfail($CategoryId)->books;
        return response()->json($books, 200);
    }


    public function getCategories()
    {
        return response()->json(Category::all(), 200);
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
    public function getPaymentStatuses()
    {
        return response()->json([
            'payment_statuses' => [
                'paid',
                'not_paid'
            ]
        ]);
    }

    //favs
    public function addToFavorite($bookId)
    {
        $book = Book::findorfail($bookId);
        Auth::user()->favoriteBooks()->syncwithoutdetaching($bookId);
        return response()->json([
            'massege' => 'book added to favorite ',
            'book' => $book
        ], 200);
    }
    public function removeFromFavorite($bookId)
    {

        Book::findorfail($bookId);
        $user = Auth::user();
        if (! $user->favoriteBooks()->Where('book_id', $bookId)->exists())
            return response()->json(['massege' => 'the book isnot in fav '], 404);
        $user->favoriteBooks()->detach($bookId);
        return response()->json(['massege' => 'book removed from favorite '], 200);
    }
    public function getFavoriteBooks()
    {
        $favBooks = Auth::user()->favoriteBooks()->get();
        return response()->json($favBooks, 200);
    }


    //show all books
    public function index()
    {
        $books = Book::all();
        return response()->json($books, 200);
    }
}
