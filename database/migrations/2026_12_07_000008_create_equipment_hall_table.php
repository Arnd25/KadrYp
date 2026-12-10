<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
     Schema::create('equipment_hall', function (Blueprint $table) {
      $table->id();
      $table->foreignId('hall_id')->constrained()->cascadeOnDelete();
      $table->foreignId('equipment_id')->constrained()->cascadeOnDelete();
      $table->unsignedSmallInteger('quantity')->default(1);
      $table->timestamps();

      $table->unique(['hall_id','equipment_id']);
     });
 }
 public function down(): void {
     Schema::dropIfExists('equipment_hall');
 }
};

