<?php

namespace App\Modules\Forum\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Modules\Forum\Models\ForumPost;

class ForumController extends Controller
{
    private function ensureWali(Request $request)
    {
        // Kalau belum login
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Kalau bukan wali
        if ($request->user()->role !== 'wali') {
            return response()->json(['message' => 'Akses hanya untuk Wali'], 403);
        }

        return null;
    }

    private function applySort($query, string $sort)
    {
        // Sort stabil: selalu tambahkan tie-breaker (id)
        if ($sort === 'popular' || $sort === 'recommend') {
            return $query->orderByDesc('likes')->orderByDesc('id');
        }

        // latest default
        return $query->orderByDesc('id');
    }

    public function index(Request $request)
    {
        if ($resp = $this->ensureWali($request)) return $resp;

        $sort = (string) $request->query('sort', 'latest');
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min($perPage, 50));

        $userId = (int) $request->user()->id;

        $query = ForumPost::query()
            ->with('wali:id,name,role')
            ->withExists([
                'likesRel as is_liked' => fn($q) => $q->where('user_id', $userId),
            ]);

        $query = $this->applySort($query, $sort);

        $data = $query->paginate($perPage);

        $data->getCollection()->transform(function ($post) use ($userId) {
            $post->is_mine = ((int) $post->wali_id === $userId);
            return $post;
        });

        return response()->json($data);
    }

    public function mine(Request $request)
    {
        if ($resp = $this->ensureWali($request)) return $resp;

        $sort = (string) $request->query('sort', 'latest');
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min($perPage, 50));

        $userId = (int) $request->user()->id;

        $query = ForumPost::query()
            ->with('wali:id,name,role')
            ->where('wali_id', $userId)
            ->withExists([
                'likesRel as is_liked' => fn($q) => $q->where('user_id', $userId),
            ]);

        $query = $this->applySort($query, $sort);

        $data = $query->paginate($perPage);

        $data->getCollection()->transform(function ($post) {
            $post->is_mine = true;
            return $post;
        });

        return response()->json($data);
    }

    public function store(Request $request)
    {
        if ($resp = $this->ensureWali($request)) return $resp;

        $data = $request->validate([
            'content' => 'required|string|max:1000',
            'image'   => 'nullable|image|max:4096',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('forum', 'public');
            $imagePath = str_replace('\\', '/', $imagePath); // normalisasi
        }

        $post = ForumPost::create([
            'wali_id'        => (int) $request->user()->id,
            'content'        => $data['content'],
            'image'          => $imagePath,
            'likes'          => 0,
            'comments_count' => 0,
        ])->load('wali:id,name,role');

        // Properti tambahan untuk frontend
        $post->is_mine = true;
        $post->is_liked = false;

        return response()->json($post, 201);
    }

    // Disarankan pakai Route Model Binding: destroy(ForumPost $post, Request $request)
    public function destroy(ForumPost $post, Request $request)
    {
        if ($resp = $this->ensureWali($request)) return $resp;

        // Pastikan hanya pemilik yang boleh hapus
        if ((int) $post->wali_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Tidak boleh menghapus postingan orang lain'], 403);
        }

        if (!empty($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
