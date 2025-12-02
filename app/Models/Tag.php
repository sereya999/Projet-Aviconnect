<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Tag extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_tag';

    protected $fillable = [
        'nom_tag',
    ];


    // Relation many-to-many avec les produits
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_tag', 'tag_id', 'product_id', 'id_tag', 'id');
    }
}
