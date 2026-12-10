<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('halls', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('slug')->unique();
      $table->string('cover_image')->nullable();
      $table->json('additional_images')->nullable();
      $table->text('description');
      $table->longText('content');
      $table->decimal('price',10,2)->default(0);
      $table->boolean('is_active')->default(true)->index();
      $table->timestamps();
    });
 }
 public function down(): void { Schema::dropIfExists('halls'); }
};
