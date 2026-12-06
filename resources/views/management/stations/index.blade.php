<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Charging Station - EVChargeHub</title>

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
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            color: white;
        }

        .button-add {
            background: #16a34a;
        }

        .button-edit {
            background: #2563eb;
        }

        .button-delete {
            background: #dc2626;
        }

        .table-wrapper {
            background: white;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .aktif {
            background: #dcfce7;
            color: #166534;
        }

        .tutup {
            background: #fee2e2;
            color: #991b1b;
        }

        .maintenance {
            background: #fef3c7;
            color: #92400e;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            display: inline;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #6b7280;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Kelola Charging Station</h1>
            <p class="subtitle">Daftar dan pengelolaan lokasi Charging Station EVChargeHub</p>
        </div>

        <a href="{{ route('admin.stations.create') }}" class="button button-add">
            + Tambah Station
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Station</th>
                    <th>Alamat</th>
                    <th>Jam Operasional</th>
                    <th>Jumlah Charger</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($stations as $station)
                    <tr>
                        <td>{{ $stations->firstItem() + $loop->index }}</td>

                        <td>{{ $station->nama_lokasi }}</td>

                        <td>{{ $station->alamat }}</td>

                        <td>
                            {{ $station->jam_buka ?? '-' }}
                            -
                            {{ $station->jam_tutup ?? '-' }}
                        </td>

                        <td>{{ $station->chargers->count() }}</td>

                        <td>
                            <span class="status {{ $station->status }}">
                                {{ $station->status }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a
                                    href="{{ route('admin.stations.edit', $station->id_location) }}"
                                    class="button button-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.stations.destroy', $station->id_location) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus Station ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="button button-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data Charging Station.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $stations->links() }}
        </div>
    </div>

</div>
</body>
</html>
