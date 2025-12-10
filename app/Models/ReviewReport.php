<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReviewReport extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'review_id',
        'reporter_id',
        'reason',
        'details',
        'status'
    ];

    public function review(){
        return $this->belongsTo(Review::class);
    }
    
    public function reporter(){
        return $this->belongsTo(User::class, 'reporter_id');
    }
}