<?php

namespace App\Modules\Forum\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Modules\Forum\Models\ForumPost;
use App\Modules\Forum\Models\ForumPostLike;

class ForumLikeController extends Controller
{
    private function ensureWali(Request $request)
    {
        // Belum login
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Bukan wali
        if ($request->user()->role !== 'wali') {
            return response()->json(['message' => 'Akses hanya untuk Wali'], 403);
        }

        return null;
    }

    public function toggle(ForumPost $post, Request $request)
    {
        if ($resp = $this->ensureWali($request)) {
            return $resp;
        }

        $userId = (int) $request->user()->id;

        return DB::transaction(function () use ($post, $userId) {
            $existing = ForumPostLike::where('post_id', $post->id)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                $existing->delete();

                // Jangan sampai minus
                if (($post->likes ?? 0) > 0) {
                    $post->decrement('likes');
                }

                $liked = false;
            } else {
                ForumPostLike::create([
                    'post_id' => $post->id,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $post->increment('likes');
                $liked = true;
            }

            $post->refresh();

            return response()->json([
                'liked' => $liked,
                'likes' => (int) $post->likes,
            ]);
        });
    }
}
