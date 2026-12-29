<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
namespace App\Http\Controllers;

use App\Http\Requests\AddBookRequest;
use App\Http\Requests\updateBookByAdminRequest;
use App\Models\Auther;
use App\Models\Book;
use App\Models\BorrowOrder;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminBookController extends Controller
{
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
    $authors = Auther::orderBy('id')->get();

    return view('admin.books.edit', compact('book', 'categories','authors'));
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
public function books(Request $request)
{
    $search = trim((string) $request->query('search'));
    $categoryId = $request->query('category');

    $categories = Category::orderBy('id')->get();

    $books = Book::query()
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                   ->orWhereHas('auther', function ($query) use ($search) {
    $query->where('name', 'like', "%{$search}%");});
            });
        })
        ->when($categoryId, function ($query) use ($categoryId) {
            $query->whereHas('categories', function ($query) use ($categoryId) {
                $query->where('categories.id', $categoryId);
            });
        })
        ->with('auther')
        ->orderBy('id')
        ->get();

    return view('admin.books.index', compact(
        'books',
        'search',
        'categories',
        'categoryId'
    ));
}
      public function showBook($bookId)
    {
        $book = Book::with(['categories','auther'])->findOrFail($bookId);
        return view('admin.books.show', compact('book'));
    }

   public function createBook()
{
    $categories = Category::orderBy('id')->get();

    $authors = Auther::orderBy('id')->get();

    return view('admin.books.create', compact('categories', 'authors'));
}

     public function storeBook(AddBookRequest $request)
{
    $data = $request->validated();

    $categories = $data['categories'];
    $author_id=$data['auther_id'];
    unset($data['categories']);
    unset($data['auther_id']);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
            ->store('books', 'public');
    } else {
        $data['image'] = null;
    }

    DB::transaction(function () use ($data, $categories,$author_id) {
        $book=Book::create($data);
        $book->categories()->attach($categories);
        $book->auther()->associate($author_id);
        $book->save();
    });

    return redirect()
        ->route('admin.books.index')
        ->with('success', 'Book added successfully.');
}


}
