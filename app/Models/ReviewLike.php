<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReviewLike extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'review_id',
        'user_id',
        'type' // 'like' ou null
    ];

    public function review(){
        return $this->belongsTo(Review::class);
    }
    
    public function user(){
        return $this->belongsTo(User::class);
    }

    // Scope pour les likes
    public function scopeLikes($query)
    {
        return $query->where('type', true);
    }

    // Scope pour les dislikes
    public function scopeDislikes($query)
    {
        return $query->where('type', false);
    }
}