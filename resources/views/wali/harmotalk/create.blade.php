<x-mobile-app title="HarmoTalk - Upload" :withNavbar="true">

    @push('styles')
    <style>
        .page-wrap {
            padding: 18px;
            padding-bottom: 120px;
            margin-top: 70px;
            /* ✅ JARAK DARI HEADER (NAIKKAN/ TURUNKAN SESUAI SELERA) */
        }

        .card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .08);
            padding: 14px;
        }

        .card h3 {
            font-size: 14px;
            font-weight: 900;
            color: #3577E5;
            margin: 2px 0 10px 0;
        }

        .img-uploader {
            margin-top: 16px;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            height: 150px;
            background: #EAF2FF;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #E6EEF9;
            cursor: pointer;
        }

        .img-uploader img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .plus-btn {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 900;
            box-shadow: 0 8px 16px rgba(0, 0, 0, .12);
            position: absolute;
            z-index: 2;
        }

        .file-input {
            display: none;
        }

        .hint {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #7A8BA6;
        }

        .field {
            margin-top: 12px;
        }

        .field input {
            width: 100%;
            border-radius: 12px;
            border: 1px solid #E6EEF9;
            padding: 12px;
            font-weight: 800;
            outline: none;
        }

        .actions {
            margin-top: 18px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel {
            border: 2px solid #3577E5;
            color: #3577E5;
            background: #fff;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 900;
            text-decoration: none;
            min-width: 110px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-post {
            border: none;
            color: #fff;
            background: #3577E5;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 900;
            min-width: 110px;
        }

        .err {
            margin: 8px 0 10px;
            font-size: 12px;
            font-weight: 800;
            color: #E53935;
        }
    </style>
    @endpush

    {{-- HEADER --}}
    <div class="header-layer">
        <x-custom-header title="HarmoTalk" />
    </div>

    {{-- CONTENT --}}
    <div class="page-wrap">
        <div class="card">
            <h3>Unggah Postingan</h3>

            @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
            @endif

            <form method="POST"
                action="{{ route('wali.harmotalk.store') }}"
                enctype="multipart/form-data">
                @csrf

                <div class="img-uploader" id="uploader">
                    <img id="previewImg" alt="preview">
                    <div class="plus-btn" id="plusBtn">+</div>
                    <input id="imageInput" class="file-input" type="file" name="image" accept="image/*">
                </div>

                <div class="hint">Silahkan Masukan Fota</div>

                <div class="field">
                    <input type="text" name="content" placeholder="Deskripsi" value="{{ old('content') }}" required>
                </div>

                <div class="actions">
                    <a href="{{ route('wali.harmotalk') }}" class="btn-cancel">Batalkan</a>
                    <button type="submit" class="btn-post">Posting</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const uploader = document.getElementById('uploader');
        const input = document.getElementById('imageInput');
        const img = document.getElementById('previewImg');
        const plus = document.getElementById('plusBtn');

        uploader?.addEventListener('click', () => input?.click());

        input?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;

            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
            if (plus) plus.style.display = 'none';
        });
    </script>
    @endpush

</x-mobile-app>