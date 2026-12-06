<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StationManagementController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan role pengguna.
     */
    private function routePrefix(): string
    {
        return auth()->user()->role === 'admin'
            ? 'admin.stations'
            : 'operator.stations';
    }

    /**
     * Menentukan route halaman daftar Station.
     */
    private function indexRoute(): string
    {
        return auth()->user()->role === 'admin'
            ? 'admin.stations.index'
            : 'operator.stations';
    }

    /**
     * Menampilkan daftar Charging Station untuk Admin.
     */
    public function index()
    {
        $stations = Location::with('chargers')
            ->orderBy('nama_lokasi')
            ->paginate(10);

        return view('management.stations.index', compact('stations'));
    }

    /**
     * Menampilkan form tambah Charging Station.
     */
    public function create()
    {
        return view('management.stations.form', [
            'station' => new Location(),
            'action' => route($this->routePrefix() . '.store'),
            'method' => 'POST',
        ]);
    }

    /**
     * Menyimpan Charging Station baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:100',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'jam_buka' => 'nullable|date_format:H:i',
            'jam_tutup' => 'nullable|date_format:H:i',
            'fasilitas' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => [
                'required',
                Rule::in(['aktif', 'tutup', 'maintenance']),
            ],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('stations', 'public');
        }

        Location::create($validated);

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Charging Station berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit Charging Station.
     */
    public function edit(Location $station)
    {
        return view('management.stations.form', [
            'station' => $station,
            'action' => route(
                $this->routePrefix() . '.update',
                $station->id_location
            ),
            'method' => 'PUT',
        ]);
    }

    /**
     * Memperbarui data Charging Station.
     */
    public function update(Request $request, Location $station)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:100',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'jam_buka' => 'nullable|date_format:H:i',
            'jam_tutup' => 'nullable|date_format:H:i',
            'fasilitas' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => [
                'required',
                Rule::in(['aktif', 'tutup', 'maintenance']),
            ],
        ]);

        // Upload foto baru jika pengguna memilih foto.
        if ($request->hasFile('foto')) {
            $newPhoto = $request->file('foto')
                ->store('stations', 'public');

            // Hapus foto lama setelah foto baru berhasil disimpan.
            if ($station->foto) {
                Storage::disk('public')->delete($station->foto);
            }

            $validated['foto'] = $newPhoto;
        }

        $station->update($validated);

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Charging Station berhasil diperbarui.');
    }

    /**
     * Menghapus Charging Station.
     */
    public function destroy(Location $station)
    {
        // Cegah penghapusan jika Station masih memiliki Charger.
        if ($station->chargers()->exists()) {
            return redirect()
                ->route($this->indexRoute())
                ->with(
                    'error',
                    'Station tidak dapat dihapus karena masih memiliki Charger.'
                );
        }

        // Cegah penghapusan jika Station masih memiliki ulasan.
        if ($station->reviews()->exists()) {
            return redirect()
                ->route($this->indexRoute())
                ->with(
                    'error',
                    'Station tidak dapat dihapus karena masih memiliki ulasan.'
                );
        }

        // Hapus foto Station jika tersedia.
        if ($station->foto) {
            Storage::disk('public')->delete($station->foto);
        }

        $station->delete();

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Charging Station berhasil dihapus.');
    }
}
