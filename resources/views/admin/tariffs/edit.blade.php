@extends('layouts.admin')

@section('title', 'Edit Tarif Charging')
@section('page-title', 'Edit Tarif Charging')
@section('page-subtitle', 'Perbarui ketentuan tarif charging untuk charging station')

@push('styles')
<style>
    .tariff-form-card { max-width: 820px; }
    .form-grid-ev { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .field { display: flex; flex-direction: column; gap: 6px; }
    .field.full { grid-column: 1 / -1; }
    .field label { font-size: 13px; font-weight: bold; color: #263b36; }
    .field input, .field select {
        width: 100%; height: 40px; padding: 0 12px; border: 1px solid #d5dfdc; border-radius: 8px; font-size: 14px; background: white;
    }
    .field input:focus, .field select:focus { outline: none; border-color: #006b59; box-shadow: 0 0 0 3px rgba(0, 107, 89, 0.12); }
    .hint { font-size: 12px; color: #82908c; }
    .error-text { color: #c43e3e; font-size: 12px; }
    @media (max-width: 650px) { .form-grid-ev { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card tariff-form-card">
        <div class="card-header">
            <div>
                <h3>Form Edit Tarif</h3>
                <p>Sesuaikan nominal harga per kWh, biaya minimum, atau masa berlaku tarif.</p>
            </div>
            <a href="{{ route('admin.tariffs.index') }}" class="btn-secondary-ev">← Kembali</a>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.tariffs.update', $tariff->id_tariff) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid-ev">
                    <div class="field full">
                        <label for="id_location">Charging Station *</label>
                        <select id="id_location" name="id_location" required>
                            <option value="">-- Pilih Charging Station --</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id_location }}" {{ old('id_location', $tariff->id_location) == $location->id_location ? 'selected' : '' }}>
                                    {{ $location->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_location')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="harga_per_kwh">Harga per kWh (Rp) *</label>
                        <input type="number" id="harga_per_kwh" name="harga_per_kwh" min="0" step="0.01" value="{{ old('harga_per_kwh', $tariff->harga_per_kwh) }}" required>
                        @error('harga_per_kwh')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="biaya_minimum">Biaya Minimum (Rp) *</label>
                        <input type="number" id="biaya_minimum" name="biaya_minimum" min="0" step="0.01" value="{{ old('biaya_minimum', $tariff->biaya_minimum) }}" required>
                        @error('biaya_minimum')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="biaya_parkir">Biaya Parkir (Rp) *</label>
                        <input type="number" id="biaya_parkir" name="biaya_parkir" min="0" step="0.01" value="{{ old('biaya_parkir', $tariff->biaya_parkir) }}" required>
                        @error('biaya_parkir')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="status">Status Tarif *</label>
                        <select id="status" name="status" required>
                            <option value="aktif" {{ old('status', $tariff->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $tariff->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="berlaku_mulai">Berlaku Mulai *</label>
                        <input type="date" id="berlaku_mulai" name="berlaku_mulai" value="{{ old('berlaku_mulai', $tariff->berlaku_mulai ? \Illuminate\Support\Carbon::parse($tariff->berlaku_mulai)->format('Y-m-d') : '') }}" required>
                        @error('berlaku_mulai')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="berlaku_selesai">Berlaku Sampai</label>
                        <input type="date" id="berlaku_selesai" name="berlaku_selesai" value="{{ old('berlaku_selesai', $tariff->berlaku_selesai ? \Illuminate\Support\Carbon::parse($tariff->berlaku_selesai)->format('Y-m-d') : '') }}">
                        <span class="hint">Kosongkan jika tidak ada tanggal akhir.</span>
                        @error('berlaku_selesai')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:24px;">
                    <button type="submit" class="btn-primary-ev">Simpan Perubahan</button>
                    <a href="{{ route('admin.tariffs.index') }}" class="btn-secondary-ev">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
