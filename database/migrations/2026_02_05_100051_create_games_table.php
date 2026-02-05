<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->integer('api_id')->unique(); // FreeToGame API ID
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->decimal('price', 10, 2)->default(0); // Always 0 for free games
            $table->string('thumbnail')->nullable(); // Game thumbnail
            $table->string('cover_image')->nullable(); // Game cover/banner
            $table->string('game_url')->nullable(); // Link to game
            $table->string('genre')->nullable(); // Game genre/category
            $table->string('platform')->nullable(); // PC, Browser, etc
            $table->string('publisher')->nullable();
            $table->string('developer')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->dateTime('release_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
