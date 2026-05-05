<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::query();

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('kode', 'like', '%' . $request->search . '%')
                    ->orWhere('petugas', 'like', '%' . $request->search . '%')
                    ->orWhere('lokasi', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $units = $query->paginate(10)->withQueryString();
        $jenisList = Unit::select('jenis')->distinct()->pluck('jenis');

        return view('admin.unit.index', compact('units', 'jenisList'));
    }

    public function create()
    {
        return view('admin.unit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:units,kode',
            'nama' => 'required',
            'jenis' => 'required',
            'status' => 'required|in:Open,Closed,Maintenance',
            'kapasitas' => 'nullable|integer',
            'lokasi' => 'nullable',
            'petugas' => 'nullable',
            'kontak' => 'nullable|string',
        ]);

        Unit::create($request->all());

        return redirect()->route('admin.unit.index')->with('success', 'Unit berhasil ditambahkan');
    }

    public function show(Unit $unit)
    {
        return view('admin.unit.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        return view('admin.unit.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'kode' => 'required|unique:units,kode,' . $unit->id,
            'nama' => 'required',
            'jenis' => 'required',
            'status' => 'required|in:Open,Closed,Maintenance',
            'kapasitas' => 'nullable|integer',
            'lokasi' => 'nullable',
            'petugas' => 'nullable',
            'kontak' => 'nullable|string',
        ]);

        $unit->update($request->all());

        return redirect()->route('admin.unit.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.unit.index')->with('success', 'Unit berhasil dihapus.');
    }
}
