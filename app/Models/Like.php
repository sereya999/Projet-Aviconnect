<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Like extends Model
{
    use HasFactory;
    protected $fillable = [
            'user_id',
            'product_id',
            'type', // 'like' ou 'dislike'
        
    ];
     // S'assurer que le type est toujours en minuscule
    public function setTypeAttribute($value)
    {
        $this->attributes['type'] = strtolower($value);
    }


    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
