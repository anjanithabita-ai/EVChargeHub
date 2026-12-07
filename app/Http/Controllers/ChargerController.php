<?php

namespace App\Http\Controllers;

use App\Models\Charger;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChargerController extends Controller
{
    // Menampilkan daftar charger
    public function index(Request $request)
    {
        $query = Charger::with('location');

        if ($request->filled('search')) {
            $query->where(
                'kode_perangkat',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('location')) {
            $query->where('id_location', $request->location);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $chargers = $query->orderBy('id_charger', 'desc')->get();
        $locations = Location::orderBy('nama_lokasi')->get();

        return view(
            'admin.chargers.index',
            compact('chargers', 'locations')
        );
    }

    // Menampilkan form tambah charger
    public function create()
    {
        $locations = Location::orderBy('nama_lokasi')->get();

        return view('admin.chargers.create', compact('locations'));
    }

    // Menyimpan charger baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_location' => 'required|exists:locations,id_location',
            'kode_perangkat' => 'required|string|max:50|unique:chargers,kode_perangkat',
            'tipe_konektor' => 'required|string|max:50',
            'daya_kw' => 'required|numeric|min:0.01',
            'status' => 'required|in:tersedia,digunakan,offline,rusak',
        ]);

        Charger::create($validated);

        return redirect()
            ->route('admin.chargers.index')
            ->with('success', 'Charger berhasil ditambahkan.');
    }

    // Menampilkan form edit charger
    public function edit(Charger $charger)
    {
        $locations = Location::orderBy('nama_lokasi')->get();

        return view(
            'admin.chargers.edit',
            compact('charger', 'locations')
        );
    }

    // Memperbarui data charger
    public function update(Request $request, Charger $charger)
    {
        $validated = $request->validate([
            'id_location' => 'required|exists:locations,id_location',
            'kode_perangkat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('chargers', 'kode_perangkat')
                    ->ignore($charger->id_charger, 'id_charger'),
            ],
            'tipe_konektor' => 'required|string|max:50',
            'daya_kw' => 'required|numeric|min:0.01',
            'status' => 'required|in:tersedia,digunakan,offline,rusak',
        ]);

        $charger->update($validated);

        return redirect()
            ->route('admin.chargers.index')
            ->with('success', 'Data charger berhasil diperbarui.');
    }

    // Menghapus charger
    public function destroy(Charger $charger)
    {
        // Cegah penghapusan jika charger memiliki riwayat pengisian
        if ($charger->chargingSessions()->exists()) {
            return redirect()
                ->route('admin.chargers.index')
                ->with(
                    'error',
                    'Charger tidak dapat dihapus karena memiliki riwayat pengisian.'
                );
        }

        $charger->delete();

        return redirect()
            ->route('admin.chargers.index')
            ->with('success', 'Charger berhasil dihapus.');
    }
}
