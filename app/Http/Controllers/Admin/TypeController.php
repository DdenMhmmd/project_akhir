<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Type;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TypeController extends Controller
{
    public function index(Request $request)
    {
        $query = Type::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $types = $query->withCount('units')->orderBy('nama')->paginate(10);

        $totalUnits = Unit::count();
        $lastUpdated = Type::latest('updated_at')->first()?->updated_at->diffForHumans() ?? 'No data';

        // PERBAIKAN: dari 'admin.types.index' jadi 'admin.type.index'
        return view('admin.type.index', compact('types', 'totalUnits', 'lastUpdated'));
    }

    public function create()
    {
        // INI SUDAH BENAR (type)
        return view('admin.type.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:types,kode',
            'nama' => 'required|string|max:100|unique:types,nama',
            'deskripsi' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:20',
            'is_active' => 'required|boolean'
        ]);

        Type::create($validated);

        // PERBAIKAN: dari 'admin.types.index' jadi 'admin.type.index'
        return redirect()->route('admin.type.index')
            ->with('success', 'Type unit created successfully.');
    }

    public function show(string $id)
    {
        $type = Type::with('units')->findOrFail($id);
        // PERBAIKAN: dari 'admin.types.show' jadi 'admin.type.show'
        return view('admin.type.show', compact('type'));
    }

    public function edit(string $id)
    {
        $type = Type::findOrFail($id);
        // INI SUDAH BENAR (type)
        return view('admin.type.edit', compact('type'));
    }

    public function update(Request $request, string $id)
    {
        $type = Type::findOrFail($id);

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('types', 'kode')->ignore($id)
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('types', 'nama')->ignore($id)
            ],
            'deskripsi' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:20',
            'is_active' => 'required|boolean'
        ]);

        $type->update($validated);

        // PERBAIKAN: dari 'admin.types.index' jadi 'admin.type.index'
        return redirect()->route('admin.type.index')
            ->with('success', 'Type unit updated successfully.');
    }

    public function destroy(string $id)
    {
        $type = Type::findOrFail($id);

        if ($type->units()->count() > 0) {
            // PERBAIKAN: dari 'admin.types.index' jadi 'admin.type.index'
            return redirect()->route('admin.type.index')
                ->with('error', 'Cannot delete type because it has associated units.');
        }

        $type->delete();

        // PERBAIKAN: dari 'admin.types.index' jadi 'admin.type.index'
        return redirect()->route('admin.type.index')
            ->with('success', 'Type unit deleted successfully.');
    }
}
