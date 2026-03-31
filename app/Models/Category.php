<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_categorie';

    protected $fillable = [
        'nom_categorie',
        'user_id',
    ];


    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
     // Relation avec les produits
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id_categorie');
    }
}
