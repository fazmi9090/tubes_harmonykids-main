@extends('layouts.wali')

@section('content')
<div class="hk-wrap">
    <div class="hk-appbar">
        <a class="hk-back" href="{{ url()->previous() }}">←</a>
        <div class="hk-title">Pengaturan</div>
        <div style="width:32px;"></div>
    </div>

    <div class="hk-card">
        <div class="hk-card-h">
            <div class="hk-h-left">
                <div class="hk-icon">🔔</div>
                <div>
                    <div class="hk-h-title">Notifikasi</div>
                    <div class="hk-h-sub">Atur notifikasi aplikasi</div>
                </div>
            </div>

            <label class="hk-switch">
                <input id="notifToggle" type="checkbox" {{ auth()->user()->notif_enabled ? 'checked' : '' }}>
                <span class="hk-slider"></span>
            </label>
        </div>
    </div>

    <div class="hk-card">
        <div class="hk-section-title">Akun</div>

        <button class="hk-btn hk-btn-outline" onclick="doLogout()">
            <span class="hk-btn-ic">⎋</span> Logout
        </button>

        <button class="hk-btn hk-btn-danger" onclick="doDeleteAccount()">
            <span class="hk-btn-ic">🗑</span> Hapus Akun
            <div class="hk-danger-sub">Tindakan ini tidak bisa dibatalkan.</div>
        </button>
    </div>

    <div id="toast" class="hk-toast"></div>
</div>

<style>
    .hk-wrap {
        max-width: 520px;
        margin: 0 auto;
        padding: 16px;
        background: #f5f7fb;
        min-height: 100vh
    }

    .hk-appbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px
    }

    .hk-back {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #fff;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .06);
        color: #111
    }

    .hk-title {
        flex: 1;
        font-weight: 800;
        font-size: 18px
    }

    .hk-card {
        background: #fff;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .06);
        margin-bottom: 12px
    }

    .hk-card-h {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px
    }

    .hk-h-left {
        display: flex;
        align-items: center;
        gap: 10px
    }

    .hk-icon {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef4ff
    }

    .hk-h-title {
        font-weight: 800
    }

    .hk-h-sub {
        font-size: 12px;
        color: #667085;
        margin-top: 2px
    }

    .hk-section-title {
        font-weight: 800;
        margin-bottom: 10px
    }

    .hk-btn {
        width: 100%;
        border-radius: 14px;
        padding: 12px 14px;
        border: 0;
        cursor: pointer;
        font-weight: 800;
        margin-top: 10px
    }

    .hk-btn-outline {
        background: #fff;
        border: 1px solid #2563eb;
        color: #2563eb
    }

    .hk-btn-danger {
        background: #fff;
        border: 1px solid #ef4444;
        color: #b91c1c;
        text-align: left
    }

    .hk-btn-ic {
        margin-right: 8px
    }

    .hk-danger-sub {
        font-size: 12px;
        color: #9b1c1c;
        font-weight: 600;
        margin-top: 4px
    }

    .hk-switch {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 30px
    }

    .hk-switch input {
        display: none
    }

    .hk-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: #d0d5dd;
        border-radius: 999px;
        transition: .2s
    }

    .hk-slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        top: 4px;
        background: white;
        border-radius: 50%;
        transition: .2s;
        box-shadow: 0 6px 14px rgba(0, 0, 0, .18)
    }

    .hk-switch input:checked+.hk-slider {
        background: #2563eb
    }

    .hk-switch input:checked+.hk-slider:before {
        transform: translateX(22px)
    }

    .hk-toast {
        position: fixed;
        left: 50%;
        bottom: 26px;
        transform: translateX(-50%);
        background: #111;
        color: #fff;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 13px;
        opacity: 0;
        pointer-events: none;
        transition: .25s
    }

    .hk-toast.show {
        opacity: 1
    }
</style>

<script>
    function toast(msg) {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.classList.add('show');
        setTimeout(() => el.classList.remove('show'), 1600);
    }

    // Notifikasi
    document.getElementById('notifToggle').addEventListener('change', function() {
        fetch('/api/wali/settings/notification', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    // jika pakai Sanctum cookie-based SPA, Anda perlu XSRF header + credentials
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    notif_enabled: this.checked ? 1 : 0
                })
            })
            .then(r => r.json())
            .then(d => toast(d.message || 'Tersimpan'))
            .catch(() => toast('Gagal menyimpan'));
    });

    // Logout
    function doLogout() {
        if (!confirm('Anda yakin ingin logout?')) return;

        fetch('/api/wali/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(() => window.location.href = '/wali/login')
            .catch(() => toast('Logout gagal'));
    }

    // Hapus akun
    function doDeleteAccount() {
        if (!confirm('Akun akan dihapus. Tindakan ini tidak bisa dibatalkan. Lanjutkan?')) return;

        fetch('/api/wali/delete-account', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(() => window.location.href = '/wali/register')
            .catch(() => toast('Gagal hapus akun'));
    }
</script>
@endsection