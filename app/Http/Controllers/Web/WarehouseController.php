<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::withCount('stockLevels')
            ->with('manager')
            ->get();

        return view('warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        $managers = User::where('is_active', true)->orderBy('name')->get();
        return view('warehouses.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:50|unique:warehouses,code',
            'type'       => 'required|in:central,regional,field',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:100',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        Warehouse::create($data);

        return redirect()->route('warehouses.index')->with('success', 'Depo eklendi.');
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load(['manager']);

        $stockLevels = $warehouse->stockLevels()
            ->with('material')
            ->orderBy('quantity')
            ->paginate(30);

        $criticalCount = $warehouse->criticalStocks()->count();

        return view('warehouses.show', compact('warehouse', 'stockLevels', 'criticalCount'));
    }

    public function edit(Warehouse $warehouse)
    {
        $managers = User::where('is_active', true)->orderBy('name')->get();
        return view('warehouses.edit', compact('warehouse', 'managers'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:50|unique:warehouses,code,' . $warehouse->id,
            'type'       => 'required|in:central,regional,field',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:100',
            'manager_id' => 'nullable|exists:users,id',
            'is_active'  => 'boolean',
        ]);

        $warehouse->update($data);

        return redirect()->route('warehouses.show', $warehouse)->with('success', 'Depo güncellendi.');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'Depo silindi.');
    }
}
