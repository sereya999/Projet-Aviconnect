<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;
    protected $fillable = [
         'product_id',
         'user_id',
         'comment',
         'created_at',
         'parent_id'
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    // Relation pour les réponses aux commentaires
    public function replies(){
        return $this->hasMany(Review::class, 'parent_id');
    }

    // Relation pour le commentaire parent
    public function parent(){
        return $this->belongsTo(Review::class, 'parent_id');
    }

    // Relation avec les likes sur les commentaires
    public function reviewLikes(){
        return $this->hasMany(ReviewLike::class);
    }
    
    // Vérifier si l'utilisateur courant a aimé le commentaire
    public function userReviewLike(){
         if (!auth()->check()) {
            return null;
        }
        return $this->hasOne(ReviewLike::class)->where('user_id', auth()->id());
    }
}
