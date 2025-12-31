<?php

namespace App\Modules\Forum\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class ForumPost extends Model
{
    protected $table = 'forum_posts';

    protected $fillable = [
        'wali_id',
        'content',
        'image',
        'likes',
        'comments_count',
    ];

    protected $appends = ['image_url'];

    public function wali()
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    public function likesRel()
    {
        return $this->hasMany(\App\Modules\Forum\Models\ForumPostLike::class, 'post_id');
    }

    // ✅ FIX: pakai FK yang benar sesuai kolom di DB
    public function comments()
    {
        $fk = Schema::hasColumn('forum_comments', 'forum_post_id')
            ? 'forum_post_id'
            : 'post_id';

        return $this->hasMany(\App\Modules\Forum\Models\ForumComment::class, $fk)
            ->latest();
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) return null;

        $path = str_replace('\\', '/', $this->image);
        $path = preg_replace('#^(public/|storage/)#', '', $path);

        return Storage::disk('public')->url($path);
    }
}
