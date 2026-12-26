<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return response('Laravel is running', 200);
});
// Admin Dashboard (session authentication). Merge into your existing routes/web.php.
Route::prefix('admin')->name('admin.')->group(function () {


    // Authentication
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');


    // Protected pages: "admin" is the alias for CheckAdmin (see README)
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Books
        // Favorite Books
        Route::get('/favorites', [AdminController::class, 'favoriteBooks'])
        ->name('favorites.index');
        Route::delete('/books/{bookId}',[AdminController::class,'deleteBook'])->whereNumber('bookId')->name('books.destroy');
        Route::get('/books', [AdminController::class, 'books'])->name('books.index');
        Route::get('/books/create', [AdminController::class, 'createBook'])->name('books.create');
        Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
        Route::get('/books/{bookId}', [AdminController::class, 'showBook'])->whereNumber('bookId')->name('books.show');
        Route::put('/books/{bookId}',[AdminController::class,'updateBook'])->whereNumber('bookId')->name('books.update');
        Route::get('/books/{bookId}/edit', [AdminController::class, 'editBook'])->whereNumber('bookId')->name('books.edit');

        // Users
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');

        // Borrows
        Route::get('/borrows', [AdminController::class, 'borrows'])->name('borrows.index');
        Route::get('/borrows/{borrowId}', [AdminController::class, 'showBorrow'])->whereNumber('borrowId')->name('borrows.show');
        Route::put('/borrows/{borrowId}', [AdminController::class, 'updateBorrow'])->whereNumber('borrowId')->name('borrows.update');
    });
});
