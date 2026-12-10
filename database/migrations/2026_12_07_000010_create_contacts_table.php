<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
     public function up() {
         Schema::create('contacts', function (Blueprint $table) {
             $table->id();
             $table->string('name');
             $table->string('phone')->nullable();
             $table->string('email')->nullable();
             $table->text('message');
             $table->string('status')->default(\App\ContactStatus::New)->index();
             $table->timestamps(); });
     }
     public function down() {
         Schema::dropIfExists('contacts');
     }
};
