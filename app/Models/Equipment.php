<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Equipment extends Model {
 use HasFactory;
 protected $table='equipment';
 protected $fillable=['name','image','description'];

 public function halls(): BelongsToMany {
     return $this->belongsToMany(Hall::class,'equipment_hall')->withPivot('quantity')->withTimestamps();
 }
}
