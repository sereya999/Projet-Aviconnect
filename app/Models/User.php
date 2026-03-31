<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\VerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;
class User extends Authenticatable implements MustVerifyEmail{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $appends = ['avatar_url'];
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role', 
        'is_active',
       'is_banned', // ← AJOUTE ÇA !
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',        // ← Gère 1/0 → true/false
        ];
    }

// Méthodes pour vérifier les rôles
public function isSuperAdmin()
{
    return $this->role === 'super_admin';
}

public function isAdmin()
{
    return $this->role === 'admin';
}

public function products()
{
    return $this->hasMany(Product::class);
}


public function categories()
{
    return $this->hasMany(Category::class, 'user_id');
}

public function company()
{
    return $this->hasOne(Company::class);
}

public function hasCompany(): bool
{
    return $this->company()->exists();
}

public function hasPendingCompanyRequest(): bool
{
    return $this->company()
                ? $this->company->isPending()
                : false;
}

public function isCompanyAdmin(): bool
{
    return $this->company()
                ? $this->company->isApproved()
                : false;
}

/**
 * Détermine si l'utilisateur a des droits d'administration
 * (soit par rôle classique, soit par entreprise validée)
 */
public function isEffectiveAdmin(): bool
{
    return $this->isAdmin()
        || $this->isSuperAdmin()
        || $this->isCompanyAdmin();
}

public function isUser()
{
    return $this->role === 'user';
}

// Vérifier si l'utilisateur est actif
    public function isActive()
    {
        return $this->is_active;
    }

    public function sendEmailVerificationNotification()
{
    $this->notify(new \App\Notifications\VerifyEmailNotification);
}

public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordNotification($token));
}

/**
     * Tous les signalements sur les commentaires de cet utilisateur
     */
    public function commentReports()
    {
        return $this->hasManyThrough(
            ReviewReport::class,
            Review::class,
            'user_id',    // clé étrangère sur reviews
            'review_id',  // clé étrangère sur review_reports
            'id',         // clé locale sur users
            'id'          // clé locale sur reviews
        );
    }

    /**
     * Signalements EN ATTENTE sur les commentaires de cet utilisateur
     */
    public function pendingCommentReports()
    {
        return $this->hasManyThrough(
            ReviewReport::class,
            Review::class,
            'user_id',
            'review_id',
            'id',
            'id'
        )->where('review_reports.status', 'pending'); // <-- QUALIFICATION EXPLICITE
    }


    /**
 * Accesseur pour l'URL complète de l'avatar
 */
/**
 * Accesseur pour l'URL complète de l'avatar
 */
public function getAvatarUrlAttribute()
{
    if ($this->avatar) {
        return asset('storage/' . $this->avatar); // ← $this->avatar, PAS auth()->user()
    }

    return asset('images/default-avatar.png');
}

}

