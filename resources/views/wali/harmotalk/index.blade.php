@php
$tab = $tab ?? 'all';
$sort = $sort ?? 'latest';
$likedPostIds = $likedPostIds ?? [];
@endphp

<x-mobile-app title="HarmoTalk" :withNavbar="true">

    @push('styles')
    <style>
        /* ===== STRUKTUR LAYER (MODEL: CARI SEKOLAH) ===== */
        .header-layer {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
        }

        .floating-area {
            position: static;
            padding: 0 24px;
            margin-top: 240px;
            margin-bottom: 18px;
            z-index: auto;
        }

        .content-scroll {
            padding-top: 0;
            padding-left: 0;
            padding-right: 0;
            padding-bottom: 120px;
            min-height: 100vh;
            background: #fff;
        }

        .tabs-row {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .tab-pill {
            background: #fff;
            color: #3577E5;
            padding: 12px 22px;
            border-radius: 14px;
            font-weight: 900;
            font-size: 14px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, .10);
            border: 1px solid rgba(53, 119, 229, .12);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
        }

        .tab-pill.active {
            background: #3577E5;
            color: #fff;
            border-color: transparent;
        }

        .tab-pill.sort {
            flex: 1;
            justify-content: space-between;
            min-width: 120px;
        }

        .sort-dd {
            position: relative;
            flex: 1;
            min-width: 120px;
        }

        .sort-menu {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 16px 35px rgba(0, 0, 0, .12);
            border: 1px solid rgba(53, 119, 229, .12);
            overflow: auto;
            display: none;
            z-index: 999;
        }

        .sort-menu.open {
            display: block;
        }

        .sort-item {
            display: block;
            padding: 12px 14px;
            font-weight: 900;
            font-size: 13px;
            color: #0F3974;
            text-decoration: none;
        }

        .sort-item:hover {
            background: #F3F7FF;
        }

        .sort-item.active {
            background: #3577E5;
            color: #fff;
        }

        .cta-banner-figma {
            background: #3C7BEA;
            color: white;
            border-radius: 22px;
            padding: 18px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 18px;
            box-shadow: 0 12px 28px rgba(53, 119, 229, 0.28);
        }

        .cta-white-btn-figma {
            background: white;
            color: #0F3974;
            padding: 10px 22px;
            border-radius: 14px;
            font-weight: 900;
            text-decoration: none;
            display: inline-block;
            margin-top: 12px;
        }

        .post {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 15px;
            margin: 0 24px 20px 24px;
            border: 1px solid #f0f0f0;
        }

        .post-head {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 12px;
        }

        .ava {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #EAF2FF;
        }

        .name {
            font-weight: 900;
            color: #0F3974;
            font-size: 14px;
        }

        .time {
            font-weight: 800;
            color: #7A8BA6;
            font-size: 11px;
        }

        .post-img-frame img {
            width: 100%;
            border-radius: 18px;
            object-fit: cover;
        }

        .content {
            font-weight: 800;
            color: #0F3974;
            font-size: 13px;
            margin: 12px 0;
        }

        .foot {
            display: flex;
            gap: 18px;
            margin-top: 12px;
            color: #7A8BA6;
            font-weight: 900;
            font-size: 13px;
            align-items: center;
        }

        .like-btn {
            all: unset;
            cursor: pointer;
        }

        .comment-box {
            margin-top: 12px;
            border-top: 1px solid #EAF2FF;
            padding-top: 10px;
            display: none;
        }

        .comment-box.active {
            display: block;
        }

        .comment-form {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .comment-input {
            flex: 1;
            border: 1px solid #E6EEF9;
            border-radius: 12px;
            padding: 10px;
            font-weight: 700;
        }

        .comment-send {
            border: none;
            background: #3577E5;
            color: #fff;
            font-weight: 900;
            border-radius: 12px;
            padding: 0 15px;
        }

        .comment-item {
            font-size: 12px;
            color: #0F3974;
            margin: 6px 0;
        }
    </style>
    @endpush

    {{-- HEADER tetap --}}
    <div class="header-layer">
        <x-custom-header title="HarmoTalk" />
    </div>

    {{-- CONTENT (tabs+CTA ikut scroll) --}}
    <div class="content-scroll">

        <div class="floating-area">
            <div class="tabs-row">
                <a class="tab-pill {{ $tab === 'all' ? 'active' : '' }}"
                    href="{{ route('wali.harmotalk', ['tab' => 'all', 'sort' => $sort]) }}">Semua</a>

                <a class="tab-pill {{ $tab === 'mine' ? 'active' : '' }}"
                    href="{{ route('wali.harmotalk', ['tab' => 'mine', 'sort' => $sort]) }}">Post Saya</a>

                <div class="sort-dd">
                    <button type="button" class="tab-pill sort" onclick="toggleSortMenu(event)">
                        Urutkan
                        <i class="fa-solid fa-chevron-down" style="font-size:12px;"></i>
                    </button>

                    <div class="sort-menu" id="sortMenu">
                        <a class="sort-item {{ $sort === 'latest' ? 'active' : '' }}"
                            href="{{ route('wali.harmotalk', ['tab' => $tab, 'sort' => 'latest']) }}">Terbaru</a>

                        <a class="sort-item {{ $sort === 'popular' ? 'active' : '' }}"
                            href="{{ route('wali.harmotalk', ['tab' => $tab, 'sort' => 'popular']) }}">Terpopuler</a>
                    </div>
                </div>
            </div>

            <div class="cta-banner-figma">
                <div style="flex: 1;">
                    <div style="font-weight:800; font-size: 14px; line-height: 1.4;">
                        “Buat postingan bersama si kecil dengan klik disini!”
                    </div>
                    <a href="{{ route('wali.harmotalk.create') }}" class="cta-white-btn-figma">Klik Disini</a>
                </div>

                <img src="{{ asset('assets/images/ortuPost.png') }}" style="height: 100px; margin-left: 10px;" alt="ortuPost">
            </div>
        </div>

        {{-- POSTS --}}
        @foreach($posts as $post)
        @php
        $nama = data_get($post,'wali.name') ?? 'User';
        $img = $post->image
        ? '/storage/'.ltrim(preg_replace('#^(public/|storage/)#','',$post->image),'/')
        : null;
        $isLiked = in_array($post->id,$likedPostIds,true);
        @endphp

        <div class="post" id="post-{{ $post->id }}">
            <div class="post-head">
                <div class="ava"></div>
                <div style="flex: 1;">
                    <div class="name">{{ $nama }}</div>
                    <div class="time">{{ $post->created_at->diffForHumans() }}</div>
                </div>
                <i class="fa-solid fa-circle-info text-blue-300"></i>
            </div>

            @if($img)
            <div class="post-img-frame"><img src="{{ $img }}" alt="post"></div>
            @endif

            <div class="content">{{ $post->content }}</div>

            <div class="foot">
                {{-- LIKE AJAX --}}
                <form class="like-form" action="{{ route('wali.harmotalk.like', $post->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button
                        type="button"
                        class="like-btn js-like-btn"
                        data-liked="{{ $isLiked ? '1' : '0' }}"
                        data-post-id="{{ $post->id }}"
                        data-url="{{ route('wali.harmotalk.like', $post->id) }}"
                        style="color: {{ $isLiked ? '#3577E5' : '#7A8BA6' }}">
                        <i class="fa-solid fa-heart"></i>
                        <span class="js-like-count" id="like-count-{{ $post->id }}">{{ $post->likes }}</span>
                    </button>
                </form>

                {{-- KOMENTAR --}}
                <span onclick="toggleComments({{ $post->id }})" style="cursor:pointer;">
                    <i class="fa-solid fa-comment"></i>
                    <span
                        class="js-comment-count"
                        id="comment-count-{{ $post->id }}"
                        data-comment-count="{{ $post->id }}">{{ $post->comments_count }}</span>
                </span>
            </div>

            <div id="comment-box-{{ $post->id }}" class="comment-box">
                <div id="comment-list-{{ $post->id }}"></div>

                <form method="POST"
                    action="{{ route('wali.harmotalk.comment',$post->id) }}"
                    class="comment-form"
                    data-post-id="{{ $post->id }}"
                    data-url="{{ route('wali.harmotalk.comment',$post->id) }}">
                    @csrf
                    <input name="comment" class="comment-input" placeholder="Tulis komentar..." required>
                    <button type="submit" class="comment-send">Kirim</button>
                </form>
            </div>
        </div>
        @endforeach

        <div class="mt-4 pb-5" style="padding: 0 24px;">
            {{-- {{ $posts->links() }} --}}
        </div>

    </div>

    @push('scripts')
    <script>
        function escapeHtml(str) {
            return (str || '').replace(/[&<>"']/g, function(m) {
                return ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [m]);
            });
        }

        function toggleComments(id) {
            const box = document.getElementById('comment-box-' + id);
            const list = document.getElementById('comment-list-' + id);

            box.classList.toggle('active');

            if (!box.classList.contains('active') || list.dataset.loaded) return;

            list.innerHTML = '<div style="font-size:12px;color:#7A8BA6">Memuat komentar...</div>';

            fetch(`/wali/harmotalk/${id}/comments`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    list.innerHTML = '';

                    if (!data || data.length === 0) {
                        list.innerHTML = '<div style="font-size:12px;color:#7A8BA6">Belum ada komentar</div>';
                        list.dataset.loaded = true;
                        return;
                    }

                    data.forEach(c => {
                        list.innerHTML += `
                        <div class="comment-item">
                            <b>${escapeHtml(c.name || 'User')}</b>: ${escapeHtml(c.content || '')}
                            <div style="font-size:10px;color:#7A8BA6;margin-top:2px;">${escapeHtml(c.time || '')}</div>
                        </div>
                    `;
                    });

                    list.dataset.loaded = true;
                })
                .catch(() => {
                    list.innerHTML = '<div style="font-size:12px;color:#E53935">Gagal memuat komentar</div>';
                });
        }

        /* DROPDOWN SORT */
        function toggleSortMenu(e) {
            e.preventDefault();
            e.stopPropagation();
            document.getElementById('sortMenu').classList.toggle('open');
        }

        document.addEventListener('click', function() {
            const menu = document.getElementById('sortMenu');
            if (menu) menu.classList.remove('open');
        });

        /* LIKE AJAX (tanpa refresh) */
        document.addEventListener('click', async function(e) {
            const btn = e.target.closest('.js-like-btn');
            if (!btn) return;

            const form = btn.closest('form.like-form');
            const token = form.querySelector('input[name="_token"]').value;
            const url = btn.dataset.url;
            const countEl = document.getElementById('like-count-' + btn.dataset.postId);

            const oldLiked = btn.dataset.liked === '1';
            const oldCount = parseInt(countEl.textContent || '0', 10);

            // Optimistic UI
            const newLiked = !oldLiked;
            btn.dataset.liked = newLiked ? '1' : '0';
            btn.style.color = newLiked ? '#3577E5' : '#7A8BA6';
            countEl.textContent = newLiked ? (oldCount + 1) : Math.max(0, oldCount - 1);

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const data = await res.json();

                if (typeof data.liked !== 'undefined') {
                    btn.dataset.liked = data.liked ? '1' : '0';
                    btn.style.color = data.liked ? '#3577E5' : '#7A8BA6';
                }
                if (typeof data.likes !== 'undefined') {
                    countEl.textContent = data.likes;
                }

            } catch (err) {
                // rollback
                btn.dataset.liked = oldLiked ? '1' : '0';
                btn.style.color = oldLiked ? '#3577E5' : '#7A8BA6';
                countEl.textContent = oldCount;
                alert('Gagal like. Pastikan route like mengembalikan JSON untuk AJAX.');
            }
        });

        /* COMMENT AJAX (tanpa refresh) */
        document.addEventListener('submit', async function(e) {
            const form = e.target.closest('.comment-form');
            if (!form) return;

            e.preventDefault();

            const url = form.dataset.url;
            const token = form.querySelector('input[name="_token"]').value;
            const postId = form.dataset.postId;
            const input = form.querySelector('input[name="comment"]');
            const text = (input.value || '').trim();
            if (!text) return;

            const list = document.getElementById('comment-list-' + postId);
            const box = document.getElementById('comment-box-' + postId);

            box?.classList.add('active');

            if (list && !list.dataset.loaded) {
                toggleComments(parseInt(postId, 10));
            }

            const tempId = 'temp-' + Date.now();
            if (list) {
                list.insertAdjacentHTML('afterbegin', `
                    <div class="comment-item" id="${tempId}">
                        <b>Anda</b>: ${escapeHtml(text)}
                        <div style="font-size:10px;color:#7A8BA6;margin-top:2px;">baru saja</div>
                    </div>
                `);
            }

            input.value = '';

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        comment: text
                    })
                });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const data = await res.json();

                const countEl = document.getElementById('comment-count-' + postId);
                if (countEl) {
                    if (typeof data.comments_count !== 'undefined') {
                        countEl.textContent = data.comments_count;
                    } else {
                        const old = parseInt(countEl.textContent || '0', 10);
                        countEl.textContent = old + 1;
                    }
                }

                const tempEl = document.getElementById(tempId);
                if (tempEl && data.comment) {
                    tempEl.innerHTML = `
                        <b>${escapeHtml(data.comment.name || 'User')}</b>: ${escapeHtml(data.comment.content || '')}
                        <div style="font-size:10px;color:#7A8BA6;margin-top:2px;">${escapeHtml(data.comment.time || 'baru saja')}</div>
                    `;
                }

            } catch (err) {
                const tempEl = document.getElementById(tempId);
                if (tempEl) tempEl.remove();
                alert('Gagal kirim komentar. Pastikan route comment mengembalikan JSON untuk AJAX.');
            }
        });
    </script>
    @endpush


</x-mobile-app>