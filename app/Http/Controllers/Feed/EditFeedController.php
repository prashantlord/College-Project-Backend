<?php

namespace App\Http\Controllers\Feed;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostInteraction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EditFeedController extends Controller
{
    public function update(Request $request, $id): Response
    {
        $post = Post::findOrFail($id);
        $user_id = $request->user()->id;


        $existingInteraction = $post->interactions()
            ->where('user_id', $user_id)
            ->first();

        if ($existingInteraction) {
            $existingInteraction->delete();
        } else {
            $post->interactions()->create([
                'user_id' => $user_id,
            ]);
        }

        return response()->noContent();
    }
}
