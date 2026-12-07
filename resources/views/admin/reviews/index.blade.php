@extends('layouts.admin')

@section('title', 'Kelola Rating dan Ulasan')
@section('page-title', 'Kelola Rating & Ulasan')
@section('page-subtitle', 'Pantau dan moderasi ulasan pengguna terhadap charging station')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="stats-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Ulasan</span>
                <div class="stat-icon">💬</div>
            </div>
            <div class="stat-number">{{ number_format($totalReviews) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Rata-rata Rating</span>
                <div class="stat-icon">★</div>
            </div>
            <div class="stat-number">{{ number_format($averageRating, 1) }} / 5.0</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Rating &amp; Ulasan Station</h3>
                <p>Tinjau umpan balik pengguna dan hapus ulasan yang tidak sesuai bila diperlukan.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reviews.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengemudi, station, isi ulasan..." style="min-width:220px;">
            <select name="station">
                <option value="">Semua Station</option>
                @foreach($stations as $st)
                    <option value="{{ $st->id_location }}" @selected((string) request('station') === (string) $st->id_location)>{{ $st->nama_lokasi }}</option>
                @endforeach
            </select>
            <select name="rating">
                <option value="">Semua Rating</option>
                @for($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" @selected((string) request('rating') === (string) $r)>{{ $r }} Bintang</option>
                @endfor
            </select>
            <button type="submit" class="btn-primary-ev">Filter</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Charging Station</th>
                        <th>Pengguna</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>{{ $reviews->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $review->station->nama_lokasi ?? '-' }}</strong></td>
                            <td>{{ $review->user->nama ?? '-' }}</td>
                            <td><span class="badge-ev badge-amber">{{ $review->rating }} ★</span></td>
                            <td style="max-width:340px;">{{ $review->ulasan ?: '-' }}</td>
                            <td style="white-space:nowrap;">{{ $review->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review->id_review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary-ev" style="height:34px;padding:0 12px;color:#c43e3e;border-color:#fecaca;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:34px;color:#82908c;">Belum ada rating dan ulasan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="pagination-box">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
@endsection
