<?php

namespace App\Modules\Forum\Models;

use Illuminate\Database\Eloquent\Model;

class ForumPostLike extends Model
{
    protected $table = 'forum_post_likes';

    protected $fillable = [
        'post_id',
        'user_id',
    ];

    public $timestamps = true;
}
