<?php

namespace App\Modules\Forum\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Modules\Forum\Models\ForumPost;


class HarmoTalkWebController extends Controller
{
    protected string $guard = 'web';

    private function authGuard()
    {
        return auth($this->guard);
    }

    private function ensureLogin()
    {
        if (!$this->authGuard()->check()) {
            return redirect()
                ->route('wali.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    public function index(Request $request)
    {
        $tab  = $request->query('tab', 'all');
        $sort = $request->query('sort', 'latest');

        // ✅ whitelist biar aman
        $tab  = in_array($tab, ['all', 'mine'], true) ? $tab : 'all';
        $sort = in_array($sort, ['latest', 'popular'], true) ? $sort : 'latest';

        $query = ForumPost::with('wali');

        if ($tab === 'mine') {
            if ($resp = $this->ensureLogin()) {
                return $resp;
            }
            $query->where('wali_id', $this->authGuard()->id());
        }

        if ($sort === 'popular') {
            $query->orderByDesc('likes')->orderByDesc('id');
        } else {
            $query->orderByDesc('id');
        }

        $posts = $query->paginate(10)->withQueryString();

        // ✅ penting untuk Blade Anda (warna like)
        $likedPostIds = [];
        if ($this->authGuard()->check()) {
            $likedPostIds = DB::table('forum_post_likes')
                ->where('user_id', $this->authGuard()->id())
                ->whereIn('post_id', $posts->pluck('id'))
                ->pluck('post_id')
                ->toArray();
        }

        return view('wali.harmotalk.index', compact('posts', 'tab', 'sort', 'likedPostIds'));
    }

    public function create()
    {
        return view('wali.harmotalk.create');
    }

    public function store(Request $request)
    {
        if ($resp = $this->ensureLogin()) {
            return $resp;
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
            'image'   => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('forum', 'public');
            $imagePath = str_replace('\\', '/', $imagePath);
        }

        ForumPost::create([
            'wali_id'        => $request->user()->id,
            'content'        => $validated['content'],
            'image'          => $imagePath,
            'likes'          => 0,
            'comments_count' => 0,
        ]);

        return redirect()
            ->route('wali.harmotalk', ['tab' => 'mine', 'sort' => 'latest'])
            ->with('success', 'Postingan berhasil dibuat.');
    }
}
