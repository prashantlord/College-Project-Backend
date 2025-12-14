<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostCategories extends Model
{
    use HasFactory;

    protected $fillable = ["post_id", "category"];


    public function post(): BelongsTo {
        return $this->belongsTo(Post::class, "post_id", "id");
    }
}
