<?php

namespace App\Models;

use App\UserRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRoles::class,
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (User $user): void {
            if ($user->role === UserRoles::Photographer) {
                $user->photographer()->firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'about' => null,
                        'experience' => 0,
                        'price' => 0,
                    ]
                );
            }
        });
    }

    public function photographer(): HasOne
    {
        return $this->hasOne(Photographer::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function albums(): HasManyThrough
    {
        return $this->hasManyThrough(
            Album::class,
            Photographer::class,
            'user_id',
            'photographer_id',
            'id',
            'id'
        );
    }
}
