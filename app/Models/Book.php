<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model

{
    protected $guarded = ['pay'];
    // public function users()
    // {
    //     return $this->belongsToMany(User::class, 'user_book')
    //         ->using(UserBook::class)
    //         ->withPivot(['return_date', 'statue', 'pay', 'address']);
    // }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }
    public function favoriteByUser()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
    public function borrowOrders()
    {
        return $this->belongsToMany(BorrowOrder::class, 'order_book')->withPivot('return_at', 'return_date');
    }
    public function auther()
    {
        return $this->belongsTo(Auther::class);
    }
}
