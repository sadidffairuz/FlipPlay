<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('animes', function(Blueprint $table){$table->id();$table->string('external_id',40)->nullable()->unique();$table->string('title',180);$table->string('creator',120)->nullable();$table->unsignedSmallInteger('episodes')->nullable();$table->string('genre',180)->nullable();$table->decimal('score',3,1)->nullable();$table->unsignedSmallInteger('year')->nullable();$table->text('image_url')->nullable();$table->text('mal_url')->nullable();$table->timestamps();}); } public function down(): void { Schema::dropIfExists('animes'); } };
