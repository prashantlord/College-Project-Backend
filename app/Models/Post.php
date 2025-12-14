<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable = ["message"];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id", "id");
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class, "post_id", "id");
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(PostInteraction::class, "post_id", "id");
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, "post_categories", "post_id", "category_id");
    }
}
