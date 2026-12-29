<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auther extends Model
{

    protected $guarded = [];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
