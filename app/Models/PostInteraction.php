<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostInteraction extends Model
{
    /** @use HasFactory<\Database\Factories\PostInteractionFactory> */
    use HasFactory;
    protected $fillable = ["user_id", "post_id"];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, "post_id", "id");
    }

    public function users(): BelongsTo {
            return $this->belongsTo(User::class, "user_id", "id");
    }
}
