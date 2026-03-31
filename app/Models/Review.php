<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Review extends Model
{
    use HasFactory;
    protected $fillable = [
         'product_id',
         'user_id',
         'comment',
         'created_at',
         'parent_id',
          'is_hidden',
          'hidden_at',
        'hidden_by',
    ];

     protected $casts = [
        'is_hidden' => 'boolean',
        'is_admin_reply' => 'boolean'
    ];

    // Relation avec la personne qui a masqué le commentaire
    public function hiddenBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hidden_by');
    }
    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    // Relation pour les réponses aux commentaires
    public function replies(){
        return $this->hasMany(Review::class, 'parent_id')->orderBy('created_at', 'asc');
    }

     // Relation pour les réponses admin
    public function adminReplies(){
        return $this->hasMany(Review::class, 'parent_id')->where('is_admin_reply', true);
    }

      // Relation pour les réponses des utilisateurs
    public function userReplies(){
        return $this->hasMany(Review::class, 'parent_id')->where('is_admin_reply', false);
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
    // public function userReviewLike(){
    //      if (!auth()->check()) {
    //         return null;
    //     }
    //     return $this->hasOne(ReviewLike::class)->where('user_id', auth()->id());
    // }

public function userReviewLike()
    {
        return $this->hasOne(ReviewLike::class)->where('user_id', auth()->id());
    }

    // Relation avec les signalements
    public function reports(){
        return $this->hasMany(ReviewReport::class);
    }

     // Méthode pour vérifier si l'utilisateur peut modifier/supprimer
    public function canModify()
    {
        return auth()->check() && (auth()->id() == $this->user_id || auth()->user()->isAdmin());
    }

      // Méthode pour obtenir les statistiques de likes
    public function getLikesCount()
    {
        return $this->reviewLikes()->count();
    }

    public function getIsLikedByUserAttribute()
{
    if (!auth()->check()) {
        return false;
    }
    
    return $this->reviewLikes()->where('user_id', auth()->id())->exists();
}
}