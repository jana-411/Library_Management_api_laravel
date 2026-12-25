<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowOrder extends Model
{
   protected $guarded = [];
   public function user()
   {
      return $this->belongsTo(User::class);
   }
   public function books()
   {
      return $this->belongsToMany(Book::class, 'order_book')->withPivot('return_date', 'returned_at');
   }
}
