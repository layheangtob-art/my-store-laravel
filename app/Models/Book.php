<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 
        'isbn', 
        'description', 
        'author_id', 
        'genre', 
        'published_at', 
        'total_copies', 
        'available_copies', 
        'cover_image', 
        'price', 
        'status'];

    //Each book belongs to one author
    //Database column: author_id
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    //Each book can have many borrowings
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function isAvailable()
    {
        return $this->available_copies > 0;
    }

    public function borrow()
    {
        if($this->available_copies > 0){
            $this->decrement('available_copies');
        }
        
    }

    public function returnBook()
    {
        if($this->available_copies < $this->total_copies){
            $this->increment('available_copies');
        }
    }
  


}
