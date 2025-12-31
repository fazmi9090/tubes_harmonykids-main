<?php

namespace App\Modules\Forum\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Modules\Forum\Models\ForumPost;
use App\Modules\Forum\Models\ForumComment;

class ForumCommentController extends Controller
{
    private function ensureLogin(Request $request)
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            return redirect()
                ->route('wali.login')
                ->with('error', 'Silakan login untuk komentar.');
        }

        return null;
    }

    public function list(ForumPost $post)
    {
        $fk = Schema::hasColumn('forum_comments', 'forum_post_id')
            ? 'forum_post_id'
            : 'post_id';

        $comments = ForumComment::with('wali')
            ->where($fk, $post->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(function ($c) {
                return [
                    'id'      => $c->id,
                    'name'    => optional($c->wali)->name ?? 'User',
                    'content' => $c->content,
                    'time'    => optional($c->created_at)->diffForHumans(),
                ];
            });

        return response()->json($comments);
    }

    public function store(Request $request, ForumPost $post)
    {
        if ($resp = $this->ensureLogin($request)) return $resp;

        // Wajib ada minimal salah satu field (comment / content)
        $data = $request->validate([
            'comment' => 'nullable|string|max:500',
            'content' => 'nullable|string|max:500',
        ]);

        $text = trim((string)($data['comment'] ?? $data['content'] ?? ''));

        if ($text === '') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Komentar tidak boleh kosong'], 422);
            }
            return back()->with('error', 'Komentar tidak boleh kosong.');
        }

        $fk = Schema::hasColumn('forum_comments', 'forum_post_id')
            ? 'forum_post_id'
            : 'post_id';

        DB::transaction(function () use ($fk, $post, $text) {
            DB::table('forum_comments')->insert([
                $fk         => $post->id,
                'user_id'    => auth()->id(),
                'content'    => $text,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $post->increment('comments_count');
        });

        $post->refresh();

        // Response JSON untuk AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'comments_count' => $post->comments_count,
                'comment' => [
                    'name'    => auth()->user()->name ?? 'User',
                    'content' => $text,
                    'time'    => 'baru saja',
                ],
            ], 201);
        }

        // Fallback non-AJAX
        return back();
    }
}
