<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('forum_post_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forum_post_id')->constrained('forum_posts')->cascadeOnDelete();
            $table->foreignId('wali_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            // supaya 1 user hanya bisa like 1x per post
            $table->unique(['forum_post_id', 'wali_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_post_likes');
    }
};
