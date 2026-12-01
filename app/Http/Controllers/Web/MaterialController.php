<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = Material::withSum('stockLevels as total_stock', 'quantity');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        $materials  = $query->paginate(30)->withQueryString();
        $categories = Material::distinct()->orderBy('category')->pluck('category')->filter();

        return view('materials.index', compact('materials', 'categories'));
    }

    public function create()
    {
        return view('materials.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateMaterial($request);
        Material::create($data);

        return redirect()->route('materials.index')->with('success', 'Malzeme eklendi.');
    }

    public function show(Material $material)
    {
        $stockLevels = $material->stockLevels()->with('warehouse')->get();
        $recentMovements = $material->movements()->with(['warehouse', 'user'])->latest()->limit(20)->get();

        return view('materials.show', compact('material', 'stockLevels', 'recentMovements'));
    }

    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $data = $this->validateMaterial($request, $material->id);
        $material->update($data);

        return redirect()->route('materials.show', $material)->with('success', 'Malzeme güncellendi.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('materials.index')->with('success', 'Malzeme silindi.');
    }

    private function validateMaterial(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code'        => 'required|string|max:50|unique:materials,code,' . $ignoreId,
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:100',
            'unit'        => 'required|string|max:20',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);
    }
}
