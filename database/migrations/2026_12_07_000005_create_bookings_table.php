<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('bookings', function (Blueprint $table) {
  $table->id();
  $table->foreignId('hall_id')->constrained()->restrictOnDelete();
  $table->foreignId('user_id')->constrained()->restrictOnDelete();
  $table->foreignId('photographer_id')->nullable()->constrained()->nullOnDelete();
  $table->date('date');
  $table->time('start_time');
  $table->time('end_time');
  $table->decimal('total_price',10,2)->default(0);
  $table->string('status',30)->default(\App\BookingStatus::New)->index();
  $table->timestamps();

 }); }
 public function down(): void { Schema::dropIfExists('bookings'); }
};
