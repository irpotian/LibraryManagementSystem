<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title','author','category','status', 'cover','created_by'];

    public function borrows() {
        return $this->hasMany(Borrow::class);
    }
}
