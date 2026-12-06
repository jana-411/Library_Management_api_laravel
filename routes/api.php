<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowOrderController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::delete('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('searchBookByName', [BookController::class, 'searchBookByName']);
    Route::get('searchBookByAuthor', [BookController::class, 'searchBookByAuthor']);
    Route::get('searchBookByCategory/{CategoryId}', [BookController::class, 'searchBookByCategory']);
    Route::get('showDetails/{bookId}', [BookController::class, 'showBookDetails']);
    Route::put('updateBook/{bookId}', [BookController::class, 'updateBookByAdmin'])->middleware('checkUser');
    Route::delete('deleteBook/{bookId}', [BookController::class, 'deleteBookByAdmin'])->middleware('checkUser');
    Route::post('borrowBook/{bookId}', [BookController::class, 'borrowBook']);


    Route::post('addBook', [BookController::class, 'addBookByAdmin'])->middleware('checkUser');
    Route::post('borrowBooks',[BorrowOrderController::class,'OrderBooks']);
});
