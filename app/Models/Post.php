<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'message',
        'category',
        'post_image',
    ];

    /**
     * Get the interactions for the post.
     */
    public function postInteractions(): HasMany
    {
        return $this->hasMany(PostInteraction::class);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get Comments from the Posts.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
