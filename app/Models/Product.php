<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'is_useful',
        'date_ajout',
        'updated_date'
    ];

    protected $casts = [
        'is_useful' => 'boolean',
        'date_ajout' => 'datetime',
        'updated_date' => 'datetime',
    ];

        // Relation avec la catégorie (one-to-many)
    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id_categorie');
    }
    // Relation many-to-many avec les tags
    public function tags() {
        return $this->belongsToMany(Tag::class, 'product_tag', 'product_id', 'tag_id', 'id', 'id_tag');
    }

    public function media(){
        return $this->hasMany(Media::class);
    }

    public function likes(){
        return $this->hasMany(Like::class);
    }
    public function userLikes(){
        return $this->hasMany(Like::class)->where('user_id', auth()->id());
    }

    public function reviews(){
        return $this->hasMany(Review::class);
    }
}
