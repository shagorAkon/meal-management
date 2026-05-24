<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'mess_id',
        'phone',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function mess(): BelongsTo
    {
        return $this->belongsTo(Mess::class);
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Check if user has a specific role slug.
     */
    public function hasRole(string $slug): bool
    {
        if ($this->role && $this->role->slug === 'super_admin') {
            return true;
        }
        return $this->role && $this->role->slug === $slug;
    }

    /**
     * Check if user has a specific permission slug.
     */
    public function hasPermission(string $slug): bool
    {
        if (!$this->role) {
            return false;
        }
        
        if ($this->role->slug === 'super_admin') {
            return true;
        }
        
        // Optimize using relationship loading/caching
        return $this->role->permissions->contains('slug', $slug);
    }
}
