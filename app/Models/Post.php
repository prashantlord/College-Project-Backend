<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable = ["user_id", "message"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id", "id");
    }

    public function medias(): HasMany
    {
        return $this->hasMany(Media::class, "post_id", "id");
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(PostInteraction::class, "post_id", "id");
    }

    public function categories(): HasMany
    {
        return $this->hasMany(PostCategories::class, "post_id", "id");
    }


    public function scopeWithRelations($query)
    {
        return $query->with(['medias', 'categories', 'interactions']);
    }

    public function scopeForUser($query, int $user_id)
    {
        return $query->where('user_id', $user_id);
    }

    public function scopeForPost($query, int $post_id)
    {
        return $query->where("id", $post_id);
    }

    public function scopeForUserPost($query, int $user_id, int $post_id)
    {
//        $posts = $request->user()->posts()->with(["medias", "interactions", "categories"])->where("id", $id)
//            ->firstOrFail()->delete();
        return $query->forPost($post_id)->withRelations()->forUser($user_id);
    }

    public function scopeForAllPost($query, User $user)
    {
        return $query->forUser($user->id)->withRelations()->latest('created_at');
    }

    public function scopeForSinglePost($query, $post_id)
    {
        return $query->withRelations()->forPost($post_id);
    }

    public function scopePublicFeed($query)
    {
        return $query->withRelations()->inRandomOrder();
    }

    public function scopeByCategory($query, $category)
    {
        return $query->whereHas('categories', function ($q) use ($category) {
            $q->where('category', $category);
        });
    }

}
