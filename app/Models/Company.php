<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'activity_type',
        'logo',
        'address',
        'phone',
        'website',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'slug',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'status'      => 'string',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helpers / Scopes
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
{
    return $query->where('status', 'rejected');
}

public function getSectorAttribute()
{
    return $this->activity_type; // alias plus parlant pour la vue
}

public function products(): HasMany
    {
        return $this->hasMany(Product::class);
        // ou si la clé étrangère est différente :
        // return $this->hasMany(Product::class, 'company_id', 'id');
    }
}

