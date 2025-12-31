<?php

namespace App\Modules\Forum\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class ForumComment extends Model
{
    protected $table = 'forum_comments';

    protected $fillable = [
        'user_id',
        'content',
        'parent_id',

        // opsional: kalau di DB Anda memang ada salah satunya
        'post_id',
        'forum_post_id',
    ];

    public function wali()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(ForumPost::class, $this->postFk());
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id')->latest();
    }

    private function postFk(): string
    {
        return Schema::hasColumn($this->table, 'forum_post_id')
            ? 'forum_post_id'
            : 'post_id';
    }
}
