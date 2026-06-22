<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['title','slug','author_id','category_id','content'];

    protected function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    protected function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

   

