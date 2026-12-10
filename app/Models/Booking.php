<?php
namespace App\Models;
use App\UserRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Booking extends Model {
 use HasFactory;
 protected $fillable=['user_id','hall_id','photographer_id','date','start_time','end_time','total_price','status','comment'];
 protected function casts(): array { return ['date'=>'date','total_price'=>'decimal:2']; }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function hall(): BelongsTo { return $this->belongsTo(Hall::class); }
 public function photographer(): BelongsTo { return $this->belongsTo(User::class)->where('role', UserRoles::Photographer); }

}
