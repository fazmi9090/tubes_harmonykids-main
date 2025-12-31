<?php

namespace App\Modules\Forum\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Forum\Models\ForumPost;

class ForumPostController extends Controller
{
    /**
     * Deteksi request yang memang mengharapkan JSON (AJAX/fetch).
     * Lebih robust daripada expectsJson().
     */
    private function isAjax(Request $request): bool
    {
        return $request->ajax() || $request->wantsJson();
    }

    private function ensureWali(Request $request)
    {
        // Belum login
        if (!$request->user()) {
            return $this->isAjax($request)
                ? response()->json(['message' => 'Unauthorized'], 401)
                : redirect()->route('wali.login')->with('error', 'Silakan login dulu.');
        }

        // Bukan wali
        if ($request->user()->role !== 'wali') {
            return $this->isAjax($request)
                ? response()->json(['message' => 'Akses hanya untuk Wali'], 403)
                : abort(403, 'Akses hanya untuk Wali');
        }

        return null;
    }

    public function store(Request $request)
    {
        if ($resp = $this->ensureWali($request)) {
            return $resp;
        }

        $data = $request->validate([
            'content' => 'required|string|max:1000',
            'image'   => 'nullable|image|max:4096',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan ke storage/app/public/forum
            $imagePath = $request->file('image')->store('forum', 'public');
            $imagePath = str_replace('\\', '/', $imagePath);
        }

        $post = ForumPost::create([
            'wali_id'        => (int) $request->user()->id,
            'content'        => $data['content'],
            'image'          => $imagePath,
            'likes'          => 0,
            'comments_count' => 0,
        ]);

        /**
         * Siapkan payload untuk UI (JSON)
         * - load relasi wali (kalau ada relasi ForumPost->wali)
         * - siapkan image_url siap pakai
         * - siapkan time human-readable
         */
        $post->refresh();

        // Kalau relasi "wali" ada di model ForumPost, ini akan membantu UI
        // Jika relasi belum ada, baris ini aman dihapus.
        $post->loadMissing('wali');

        if ($this->isAjax($request)) {
            return response()->json([
                'message' => 'Postingan berhasil dibuat.',
                'post' => [
                    'id'             => $post->id,
                    'content'        => $post->content,
                    'likes'          => (int) $post->likes,
                    'comments_count' => (int) $post->comments_count,
                    'created_at'     => optional($post->created_at)->toISOString(),
                    'time_human'     => optional($post->created_at)->diffForHumans(),
                    'wali' => [
                        'id'   => data_get($post, 'wali.id'),
                        'name' => data_get($post, 'wali.name') ?? 'User',
                    ],
                    'image_path' => $post->image, // path di disk public
                    'image_url'  => $post->image ? asset('storage/' . ltrim($post->image, '/')) : null,
                ],
            ], 201);
        }

        // Web biasa (non-AJAX)
        return redirect()
            ->route('wali.harmotalk', ['tab' => 'mine', 'sort' => 'latest'])
            ->with('success', 'Postingan berhasil dibuat.');
    }
}
