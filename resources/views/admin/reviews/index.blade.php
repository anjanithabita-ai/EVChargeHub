<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan & Feedback - EVChargeHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

@include('admin.partials.sidebar-styles')

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            min-height: 100vh;
            width: calc(100% - 250px);
        }

        .topbar {
            min-height: 76px;
            background: white;
            border-bottom: 1px solid #e4ebe8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 32px;
        }

        .page-title {
            font-size: 21px;
            font-weight: bold;
            color: #123f37;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification,
        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .notification {
            background: #e9faf4;
        }

        .profile-icon {
            background: #dff7ed;
        }

        .admin-name {
            font-size: 13px;
            font-weight: bold;
            color: #16483f;
        }

        .content {
            padding: 30px 32px 50px;
        }

        .welcome {
            background: linear-gradient(120deg, #e7fff5, #d4f7e9);
            border: 1px solid #bdebd9;
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            color: #07594d;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #315f57;
            font-size: 14px;
            line-height: 1.7;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid #e4eeeb;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        .summary-card small {
            display: block;
            color: #718681;
            margin-bottom: 10px;
            font-size: 12px;
        }

        .summary-card strong {
            color: #00896e;
            font-size: 27px;
        }

        .section-title {
            font-size: 19px;
            color: #124d43;
            margin-bottom: 16px;
        }

        .filter-card,
        .review-card {
            background: white;
            border: 1px solid #e4eeeb;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #315f57;
        }

        select,
        textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d9e7e2;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            background: #fff;
            color: #163b35;
        }

        select:focus,
        textarea:focus {
            outline: none;
            border-color: #10aa79;
        }

        button,
        .reset-button {
            border: none;
            border-radius: 9px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-family: inherit;
        }

        .filter-button {
            background: #00896e;
            color: white;
        }

        .reset-button {
            background: #edf5f2;
            color: #315f57;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .reviewer {
            font-weight: bold;
            color: #126052;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .review-meta {
            font-size: 12px;
            color: #718681;
            line-height: 1.8;
        }

        .rating {
            color: #e5a400;
            font-size: 17px;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .review-comment {
            color: #385c54;
            font-size: 14px;
            line-height: 1.7;
            margin: 12px 0;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff3d9;
            color: #a66b00;
        }

        .status-replied {
            background: #e0f7ed;
            color: #00896e;
        }

        .reply-box {
            background: #f5faf8;
            border-radius: 12px;
            padding: 15px;
            margin-top: 15px;
        }

        .reply-box label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #126052;
        }

        .reply-box textarea {
            min-height: 85px;
            resize: vertical;
            margin-bottom: 10px;
        }

        .reply-button {
            background: #00896e;
            color: white;
        }

        .reply-existing {
            background: #eaf8f2;
            border-left: 4px solid #10aa79;
            padding: 13px 15px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .reply-existing strong {
            color: #08725c;
            font-size: 13px;
        }

        .reply-existing p {
            margin-top: 7px;
            color: #315f57;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e0f7ed;
            color: #08725c;
        }

        .alert-error {
            background: #ffe9e9;
            color: #a52b2b;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #718681;
            font-size: 14px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination svg {
            width: 18px;
        }

        .pagination p {
            font-size: 12px;
            color: #718681;
            margin-bottom: 12px;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .content {
                padding: 24px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 20px 16px 35px;
            }

            .topbar {
                padding: 15px 18px;
            }

            .page-title {
                font-size: 17px;
            }

            .admin-name,
            .notification {
                display: none;
            }

            .welcome {
                padding: 20px;
            }

            .welcome h1 {
                font-size: 21px;
            }

            .review-header {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <div class="page-title">Ulasan & Feedback</div>

            <div class="admin-profile">
                <div class="notification">🔔</div>
                <div class="profile-icon">👤</div>

                <div class="admin-name">
                    {{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}
                </div>
            </div>
        </header>

        <div class="content">

            <section class="welcome">
                <h1>⭐ Ulasan & Feedback</h1>

                <p>
                    Kelola rating dan ulasan pengguna terhadap
                    layanan Charging Station EVChargeHub.
                    Admin dapat memantau ulasan dan memberikan balasan.
                </p>
            </section>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="summary-grid">

                <div class="summary-card">
                    <small>⭐ Total Ulasan</small>
                    <strong>{{ $totalReviews }}</strong>
                </div>

                <div class="summary-card">
                    <small>🌟 Rata-rata Rating</small>
                    <strong>{{ number_format($averageRating ?? 0, 1) }}/5</strong>
                </div>

                <div class="summary-card">
                    <small>📩 Belum Dibalas</small>
                    <strong>{{ $unansweredReviews }}</strong>
                </div>

            </div>

            <h2 class="section-title">Filter Ulasan</h2>

            <div class="filter-card">

                <form action="{{ route('admin.reviews.index') }}"
                      method="GET"
                      class="filter-form">

                    <div class="form-group">
                        <label>Charging Station</label>

                        <select name="station">
                            <option value="">Semua Charging Station</option>

                            @foreach($stations as $station)
                                <option value="{{ $station->id_location }}"
                                    {{ request('station') == $station->id_location ? 'selected' : '' }}>
                                    {{ $station->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status Balasan</label>

                        <select name="reply_status">
                            <option value="">Semua Status</option>

                            <option value="unanswered"
                                {{ request('reply_status') == 'unanswered' ? 'selected' : '' }}>
                                Belum Dibalas
                            </option>

                            <option value="replied"
                                {{ request('reply_status') == 'replied' ? 'selected' : '' }}>
                                Sudah Dibalas
                            </option>
                        </select>
                    </div>

                    <div style="display:flex; gap:8px;">
                        <button type="submit" class="filter-button">
                            Terapkan
                        </button>

                        <a href="{{ route('admin.reviews.index') }}"
                           class="reset-button">
                            Reset
                        </a>
                    </div>

                </form>

            </div>

            <h2 class="section-title">Daftar Ulasan Pengguna</h2>

            @forelse($reviews as $review)

                <div class="review-card">

                    <div class="review-header">

                        <div>
                            <div class="reviewer">
                                {{ $review->user->nama ?? $review->user->name ?? 'Pengguna' }}
                            </div>

                            <div class="review-meta">
                                📍 {{ $review->location->nama_lokasi ?? 'Station tidak tersedia' }}
                                <br>

                                ⚡ Sesi #{{ $review->id_session }}
                                <br>

                                📅 {{ $review->created_at?->format('d M Y, H:i') ?? '-' }}
                            </div>
                        </div>

                        @if($review->balasan_admin)
                            <span class="status status-replied">
                                Sudah Dibalas
                            </span>
                        @else
                            <span class="status status-pending">
                                Belum Dibalas
                            </span>
                        @endif

                    </div>

                    <div class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $review->rating ? '★' : '☆' }}
                        @endfor

                        <span style="font-size:12px; color:#718681; letter-spacing:0;">
                            {{ $review->rating }}/5
                        </span>
                    </div>

                    <div class="review-comment">
                        {{ $review->komentar ?: 'Pengguna hanya memberikan rating tanpa komentar.' }}
                    </div>

                    @if($review->balasan_admin)

                        <div class="reply-existing">
                            <strong>💬 Balasan Admin</strong>

                            <p>{{ $review->balasan_admin }}</p>

                            <p style="font-size:11px; color:#718681;">
                                Dibalas pada:
                                {{ $review->dibalas_pada?->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>

                    @endif

                    <div class="reply-box">

                        <form action="{{ route('admin.reviews.reply', $review->id_review) }}"
                              method="POST">

                            @csrf

                            <label>
                                {{ $review->balasan_admin ? 'Ubah Balasan Admin' : 'Berikan Balasan' }}
                            </label>

                            <textarea
                                name="balasan_admin"
                                placeholder="Tuliskan balasan untuk pengguna..."
                                required
                            >{{ $review->balasan_admin }}</textarea>

                            <button type="submit" class="reply-button">
                                {{ $review->balasan_admin ? 'Perbarui Balasan' : 'Kirim Balasan' }}
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="review-card empty">
                    <div style="font-size:35px; margin-bottom:10px;">⭐</div>

                    <strong>Belum ada ulasan</strong>

                    <p style="margin-top:8px;">
                        Belum terdapat ulasan yang sesuai dengan filter yang dipilih.
                    </p>
                </div>

            @endforelse

            <div class="pagination">
                {{ $reviews->links() }}
            </div>

        </div>

    </main>

</body>
</html>