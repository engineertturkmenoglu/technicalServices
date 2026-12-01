<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    public function index()
    {
        $transfers = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'requestedBy'])->latest()->paginate(20);
        return view('stock-transfers.index', compact('transfers'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $materials  = Material::where('is_active', true)->orderBy('name')->get();
        return view('stock-transfers.create', compact('warehouses', 'materials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'from_warehouse_id'    => 'required|exists:warehouses,id|different:to_warehouse_id',
            'to_warehouse_id'      => 'required|exists:warehouses,id',
            'transfer_date'        => 'nullable|date',
            'notes'                => 'nullable|string',
            'items'                => 'required|array|min:1',
            'items.*.material_id'  => 'required|exists:materials,id',
            'items.*.quantity'     => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($data) {
            $transfer = StockTransfer::create([
                'from_warehouse_id' => $data['from_warehouse_id'],
                'to_warehouse_id'   => $data['to_warehouse_id'],
                'requested_by'      => Auth::id(),
                'transfer_date'     => $data['transfer_date'] ?? today(),
                'notes'             => $data['notes'],
                'status'            => 'pending',
            ]);

            foreach ($data['items'] as $item) {
                $transfer->items()->create([
                    'material_id' => $item['material_id'],
                    'quantity'    => $item['quantity'],
                ]);
            }
        });

        return redirect()->route('stock-transfers.index')->with('success', 'Transfer talebi oluşturuldu.');
    }

    public function show(StockTransfer $stockTransfer)
    {
        $stockTransfer->load(['fromWarehouse', 'toWarehouse', 'requestedBy', 'approvedBy', 'items.material']);
        return view('stock-transfers.show', compact('stockTransfer'));
    }

    public function edit(StockTransfer $stockTransfer) { abort(404); }
    public function update(Request $request, StockTransfer $stockTransfer) { abort(404); }

    public function destroy(StockTransfer $stockTransfer)
    {
        abort_if($stockTransfer->status !== 'pending', 403, 'Sadece bekleyen transferler iptal edilebilir.');
        $stockTransfer->update(['status' => 'cancelled']);
        return redirect()->route('stock-transfers.index')->with('success', 'Transfer iptal edildi.');
    }

    public function approve(StockTransfer $transfer)
    {
        abort_if($transfer->status !== 'pending', 403);
        $transfer->update([
            'status'      => 'approved',
            'approved_by' => Auth::id(),
        ]);
        return back()->with('success', 'Transfer onaylandı.');
    }

    public function complete(StockTransfer $transfer)
    {
        abort_if($transfer->status !== 'approved', 403);

        DB::transaction(function () use ($transfer) {
            $transfer->load('items');

            foreach ($transfer->items as $item) {
                // Kaynak depodan çık
                $fromStock = StockLevel::firstOrCreate(
                    ['warehouse_id' => $transfer->from_warehouse_id, 'material_id' => $item->material_id],
                    ['quantity' => 0, 'min_quantity' => 0]
                );
                $beforeFrom = (float) $fromStock->quantity;
                $afterFrom  = $beforeFrom - $item->quantity;
                abort_if($afterFrom < 0, 422, 'Kaynak depoda yetersiz stok.');
                $fromStock->update(['quantity' => $afterFrom]);

                StockMovement::create([
                    'warehouse_id'    => $transfer->from_warehouse_id,
                    'material_id'     => $item->material_id,
                    'user_id'         => Auth::id(),
                    'type'            => 'out_transfer',
                    'quantity'        => $item->quantity,
                    'quantity_before' => $beforeFrom,
                    'quantity_after'  => $afterFrom,
                    'transfer_id'     => $transfer->id,
                ]);

                // Hedef depoya gir
                $toStock = StockLevel::firstOrCreate(
                    ['warehouse_id' => $transfer->to_warehouse_id, 'material_id' => $item->material_id],
                    ['quantity' => 0, 'min_quantity' => 0]
                );
                $beforeTo = (float) $toStock->quantity;
                $afterTo  = $beforeTo + $item->quantity;
                $toStock->update(['quantity' => $afterTo]);

                StockMovement::create([
                    'warehouse_id'    => $transfer->to_warehouse_id,
                    'material_id'     => $item->material_id,
                    'user_id'         => Auth::id(),
                    'type'            => 'in_transfer',
                    'quantity'        => $item->quantity,
                    'quantity_before' => $beforeTo,
                    'quantity_after'  => $afterTo,
                    'transfer_id'     => $transfer->id,
                ]);
            }

            $transfer->update(['status' => 'completed']);
        });

        return back()->with('success', 'Transfer tamamlandı, stoklar güncellendi.');
    }
}
