<?php
namespace App\Models;
use App\UserRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
     use HasFactory, Notifiable;

     protected $fillable=['name','email','password','role', 'about', 'avatar', 'experience'];
     protected $hidden=['password','remember_token'];


    protected function casts() {
         return [
             'email_verified_at'=>'datetime',
             'password'=>'hashed',
             'role'=>UserRoles::class,
         ];
     }
     public function bookings() {
         return $this->hasMany(Booking::class);
     }

     public function albums() {
        return $this->hasMany(Album::class);
     }

}
