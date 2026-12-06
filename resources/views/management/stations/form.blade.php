<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $station->exists ? 'Edit' : 'Tambah' }} Charging Station - EVChargeHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #263238;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .current-photo {
            max-width: 180px;
            display: block;
            margin-top: 10px;
            border-radius: 7px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .button {
            border: none;
            border-radius: 6px;
            padding: 11px 18px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .save {
            background: #16a34a;
            color: white;
        }

        .cancel {
            background: #e5e7eb;
            color: #374151;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>
        {{ $station->exists ? 'Edit Charging Station' : 'Tambah Charging Station' }}
    </h1>

    <p class="subtitle">
        Lengkapi informasi lokasi Charging Station berikut.
    </p>

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:18px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($method === 'PUT')
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_lokasi">Nama Station *</label>
            <input
                type="text"
                id="nama_lokasi"
                name="nama_lokasi"
                value="{{ old('nama_lokasi', $station->nama_lokasi) }}"
                maxlength="100"
                required
            >
            @error('nama_lokasi')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Lengkap *</label>
            <textarea
                id="alamat"
                name="alamat"
                required
            >{{ old('alamat', $station->alamat) }}</textarea>
            @error('alamat')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="form-group">
                <label for="latitude">Latitude *</label>
                <input
                    type="number"
                    step="any"
                    id="latitude"
                    name="latitude"
                    value="{{ old('latitude', $station->latitude) }}"
                    min="-90"
                    max="90"
                    required
                >
                @error('latitude')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="longitude">Longitude *</label>
                <input
                    type="number"
                    step="any"
                    id="longitude"
                    name="longitude"
                    value="{{ old('longitude', $station->longitude) }}"
                    min="-180"
                    max="180"
                    required
                >
                @error('longitude')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label for="jam_buka">Jam Buka</label>
                <input
                    type="time"
                    id="jam_buka"
                    name="jam_buka"
                    value="{{ old('jam_buka', $station->jam_buka ? substr($station->jam_buka, 0, 5) : '') }}"
                >
                @error('jam_buka')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jam_tutup">Jam Tutup</label>
                <input
                    type="time"
                    id="jam_tutup"
                    name="jam_tutup"
                    value="{{ old('jam_tutup', $station->jam_tutup ? substr($station->jam_tutup, 0, 5) : '') }}"
                >
                @error('jam_tutup')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="fasilitas">Fasilitas</label>
            <textarea
                id="fasilitas"
                name="fasilitas"
            >{{ old('fasilitas', $station->fasilitas) }}</textarea>
            @error('fasilitas')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="foto">Foto Station</label>
            <input
                type="file"
                id="foto"
                name="foto"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small style="color:#6b7280;">
                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </small>

            @if($station->foto)
                <img
                    src="{{ asset('storage/' . $station->foto) }}"
                    alt="Foto Station"
                    class="current-photo"
                >
            @endif

            @error('foto')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status Station *</label>
            <select id="status" name="status" required>
                <option value="aktif"
                    {{ old('status', $station->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="tutup"
                    {{ old('status', $station->status) === 'tutup' ? 'selected' : '' }}>
                    Tutup
                </option>

                <option value="maintenance"
                    {{ old('status', $station->status) === 'maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="button save">
                {{ $station->exists ? 'Simpan Perubahan' : 'Tambah Station' }}
            </button>

            <a
                href="{{ auth()->user()->role === 'admin' ? route('admin.stations.index') : route('operator.stations') }}"
                class="button cancel"
            >
                Batal
            </a>
        </div>

    </form>

</div>

</body>
</html>
