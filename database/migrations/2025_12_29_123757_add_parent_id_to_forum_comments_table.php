<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('forum_comments', function (Blueprint $table) {
            // MariaDB aman pakai CHANGE COLUMN
            if (Schema::hasColumn('forum_comments', 'post_id') && !Schema::hasColumn('forum_comments', 'forum_post_id')) {
                $table->renameColumn('post_id', 'forum_post_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forum_comments', function (Blueprint $table) {
            if (Schema::hasColumn('forum_comments', 'forum_post_id') && !Schema::hasColumn('forum_comments', 'post_id')) {
                $table->renameColumn('forum_post_id', 'post_id');
            }
        });
    }
};
