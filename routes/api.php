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
Route::get('/books', [BookController::class, 'index']);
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
    Route::get('searchBookByAuther', [BookController::class, 'searchBookByAuther']);
    Route::get('searchBookByCategory/{CategoryId}', [BookController::class, 'searchBookByCategory']);


    Route::get('showDetails/{bookId}', [BookController::class, 'showBookDetails']);

    //orders and returns
    Route::post('OrderBooks', [BorrowOrderController::class, 'OrderBooks']);
    Route::post('returnBook', [BorrowOrderController::class, 'returnBook']);


    Route::put('updateStatus/{orderId}', [BorrowOrderController::class, 'updateStatusByUser']);
    Route::get('getUserBorrows', [BorrowOrderController::class, 'getUserBorrows']);
    Route::get('getBorrowHistoryByUser', [BorrowOrderController::class, 'getBorrowHistoryByUser']);
    Route::get('/borrowStatuses', [BorrowOrderController::class, 'getBorrowStatuses']);
    Route::get('/paymentStatuses', [BorrowOrderController::class, 'getPaymentStatuses']);


    Route::post('addToFavorite/{bookId}', [BookController::class, 'addToFavorite']);
    Route::delete('removeFromFavorite/{bookId}', [BookController::class, 'removeFromFavorite']);
    Route::get('getFavoriteBooks', [BookController::class, 'getFavoriteBooks']);
    // Route::get('booksCategories', [BookController::class, 'getBooksWithCategories']);
    Route::get('getCategories', [BookController::class, 'getCategories']);
});
