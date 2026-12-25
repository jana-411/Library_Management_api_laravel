<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowOrderController;
use App\Http\Controllers\PasswordResetOtpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::delete('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/books', [BookController::class, 'showAllBooks']);
Route::get('/users', [UserController::class, 'index']);



Route::post('verifyotp', [UserController::class, 'verifyOtp']);
Route::post('resendotp', [UserController::class, 'resendOtp']);

Route::post('forgotPassword', [PasswordResetOtpController::class, 'forgotPassword']);
Route::post('verifyResetOtp', [PasswordResetOtpController::class, 'verifyResetOtp']);
Route::post('resetPassword', [PasswordResetOtpController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('storeProfile', [ProfileController::class, 'storeProfile']);
    Route::get('showProfile', [ProfileController::class, 'showProfile']);
    Route::put('updateProfile', [ProfileController::class, 'updateProfile']);


    Route::get('searchBookByName', [BookController::class, 'searchBookByName']);
    Route::get('searchBookByAuthor', [BookController::class, 'searchBookByAuthor']);
    Route::get('searchBookByCategory/{CategoryId}', [BookController::class, 'searchBookByCategory']);

    Route::get('showDetails/{bookId}', [BookController::class, 'showBookDetails']);

    Route::put('updateBook/{bookId}', [BookController::class, 'updateBookByAdmin'])->middleware('checkUser');
    // Route::delete('deleteBook/{bookId}', [BookController::class, 'deleteBookByAdmin'])->middleware('checkUser');

    // Route::post('borrowBook/{bookId}', [BookController::class, 'borrowBook']);



    Route::post('addBook', [BookController::class, 'addBookByAdmin'])->middleware('checkUser');
    Route::post('OrderBooks', [BorrowOrderController::class, 'OrderBooks']);

    Route::post('returnBook', [BorrowOrderController::class, 'returnBook']);


    Route::put('updateStatus/{orderId}', [BorrowOrderController::class, 'updateStatusByUser']);
    Route::put('updatePay/{borrowId}', [BorrowOrderController::class, 'updatePayAndStatusByAdmin'])->middleware('checkUser');
    Route::get('getUserBorrows', [BorrowOrderController::class, 'getUserBorrows']);
    Route::get('getUserBorrowsByAdmin', [BorrowOrderController::class, 'getUserBorrowsByAdmin'])->middleware('checkUser');
    Route::get('getBorrowHistoryByUser', [BorrowOrderController::class, 'getBorrowHistoryByUser']);
    Route::get('getBorrowHistoryByAdmin', [BorrowOrderController::class, 'getBorrowHistoryByAdmin'])->middleware('checkUser');
    Route::get('/borrowStatuses', [BorrowOrderController::class, 'getBorrowStatuses']);
    Route::get('/paymentStatuses', [BorrowOrderController::class, 'getPaymentStatuses']);


    Route::post('addToFavorite/{bookId}', [BookController::class, 'addToFavorite']);
    Route::delete('removeFromFavorite/{bookId}', [BookController::class, 'removeFromFavorite']);
    Route::get('getFavoriteBooks', [BookController::class, 'getFavoriteBooks']);
    Route::get('getFavoriteBooksByAdmin', [BookController::class, 'getFavoriteBooksByAdmin'])->middleware('checkUser');
    Route::get(
        'booksCategories',
        [BookController::class, 'getBooksWithCategories']
    )->middleware('checkUser');

    Route::get('getCategories', [BookController::class, 'getCategories']);

    Route::post('addCategoryByAdmin', [BookController::class, 'addCategoryByAdmin'])->middleware('checkUser');
});
