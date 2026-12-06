<?php

namespace App\Http\Controllers;

use App\Http\Requests\borrowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowOrderController extends Controller
{
    public function OrderBooks(borrowRequest $request){
        $data=$request->validated();

        $order=Auth::user()->borrowOrders()->create(['address'=>$data['address']]);
        foreach($data['books'] as $book){
                $order->books()->attach($book['book_id'],[
                'return_date'=>$book['return_date']]);
        }
        return response()->json(['message'], 201);
    }
}
