<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Media extends Model
{
    use HasFactory;
    protected $fillable = [
         'product_id',
         'file_name',
         'file_path',
         'file_type',
         'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
    public function product(){
        return $this->belongsTo(Product::class);
    }
}
