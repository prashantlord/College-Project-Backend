<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = ['user_id', 'post_id', 'message'];

    /**
     * Get Posts from the comment.
     */
    public function posts(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Get User from the comment.
     */
    public function users(): belongsTo
    {
        return $this->belongsTo(User::class);
    }
}
