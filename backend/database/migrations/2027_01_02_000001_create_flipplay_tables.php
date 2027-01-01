<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // pembuat
            $t->string('title')->unique();
            $t->string('type');
            $t->string('genre');
            $t->string('aura');
            $t->text('description')->nullable();
            $t->string('file_path')->nullable();
            $t->timestamps();
        });
        Schema::create('media_user', function (Blueprint $t) { // pivot koleksi
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $t->primary(['user_id', 'media_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('media_user');
        Schema::dropIfExists('media');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
