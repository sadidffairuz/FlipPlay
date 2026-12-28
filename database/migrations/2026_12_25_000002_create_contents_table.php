<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('contents', function (Blueprint $table) { $table->id(); $table->string('media_type',30)->default('anime')->index(); $table->string('title',180); $table->text('synopsis')->nullable(); $table->string('creator',120)->nullable(); $table->json('genres')->nullable(); $table->unsignedSmallInteger('episodes')->nullable(); $table->unsignedSmallInteger('chapters')->nullable(); $table->string('status',30)->nullable(); $table->decimal('score',3,1)->nullable(); $table->unsignedSmallInteger('release_year')->nullable(); $table->string('cover_path')->nullable(); $table->text('external_url')->nullable(); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('contents'); }
};
