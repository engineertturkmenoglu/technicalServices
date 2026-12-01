<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['warehouse', 'material', 'user', 'workOrder'])
            ->latest();

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }
        if ($request->filled('material_id')) {
            $query->where('material_id', $request->material_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements  = $query->paginate(30)->withQueryString();
        $warehouses = Warehouse::orderBy('name')->get();
        $materials  = Material::where('is_active', true)->orderBy('name')->get();

        return view('stock-movements.index', compact('movements', 'warehouses', 'materials'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $materials  = Material::where('is_active', true)->orderBy('name')->get();

        return view('stock-movements.create', compact('warehouses', 'materials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'warehouse_id'  => 'required|exists:warehouses,id',
            'material_id'   => 'required|exists:materials,id',
            'type'          => 'required|in:in_purchase,in_return,in_transfer,out_work_order,out_scrap,out_transfer',
            'quantity'      => 'required|numeric|min:0.01',
            'reference_no'  => 'nullable|string|max:100',
            'notes'         => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $stockLevel = StockLevel::firstOrCreate(
                ['warehouse_id' => $data['warehouse_id'], 'material_id' => $data['material_id']],
                ['quantity' => 0, 'min_quantity' => 0]
            );

            $before = (float) $stockLevel->quantity;
            $isIn   = str_starts_with($data['type'], 'in_');
            $after  = $isIn ? $before + $data['quantity'] : $before - $data['quantity'];

            if ($after < 0) {
                throw new \Exception('Yetersiz stok. Mevcut: ' . $before . ', İstenen: ' . $data['quantity']);
            }

            $stockLevel->update(['quantity' => $after]);

            StockMovement::create([
                ...$data,
                'user_id'         => Auth::id(),
                'quantity_before' => $before,
                'quantity_after'  => $after,
            ]);
        });

        return redirect()->route('stock-movements.index')->with('success', 'Stok hareketi kaydedildi.');
    }
}
