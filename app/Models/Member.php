<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    //2
    protected $fillable = ['name'];

    //3
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
