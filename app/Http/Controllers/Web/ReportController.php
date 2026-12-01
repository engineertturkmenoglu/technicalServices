<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Subcontractor;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function workOrders(Request $request)
    {
        $query = WorkOrder::with(['location', 'subcontractor'])
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->when($request->priority,  fn($q) => $q->where('priority', $request->priority));

        $orders = (clone $query)->latest()->paginate(30)->withQueryString();

        // Her özet kendi kopyası üzerinden: filtreler birbirine eklenmesin.
        $summary = [
            'total'     => (clone $query)->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'overdue'   => (clone $query)->where('sla_breached', true)->count(),
            'avg_hours' => (clone $query)->where('status', 'completed')
                ->whereNotNull('assigned_at')->whereNotNull('completed_at')
                ->selectRaw('AVG('.WorkOrder::hoursBetweenSql('assigned_at', 'completed_at').') as avg')
                ->value('avg'),
        ];

        return view('reports.work-orders', compact('orders', 'summary'));
    }

    public function subcontractorPerformance(Request $request)
    {
        $subcontractors = Subcontractor::withCount([
            'workOrders as total_orders',
            'workOrders as completed_orders' => fn($q) => $q->where('status', 'completed'),
            'workOrders as sla_breached'     => fn($q) => $q->where('sla_breached', true),
        ])
        ->with(['workOrders' => fn($q) => $q->where('status', 'completed')
            ->selectRaw('assigned_subcontractor_id, AVG('.WorkOrder::hoursBetweenSql('assigned_at', 'completed_at').') as avg_hours')
            ->groupBy('assigned_subcontractor_id')
        ])
        ->when($request->status, fn($q) => $q->where('status', $request->status))
        ->get();

        return view('reports.subcontractor-performance', compact('subcontractors'));
    }

    public function stock(Request $request)
    {
        $movements = StockMovement::with(['warehouse', 'material', 'user'])
            ->when($request->warehouse_id, fn($q) => $q->where('warehouse_id', $request->warehouse_id))
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $consumptionByMaterial = StockMovement::where('type', 'out_work_order')
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->with('material')
            ->select('material_id', DB::raw('SUM(quantity) as total_consumed'))
            ->groupBy('material_id')
            ->orderByDesc('total_consumed')
            ->limit(10)
            ->get();

        return view('reports.stock', compact('movements', 'consumptionByMaterial'));
    }

    public function exportWorkOrders(Request $request)
    {
        // CSV export
        $orders = WorkOrder::with(['location', 'subcontractor'])
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->get();

        $filename = 'is-emirleri-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($file, ['İş Emri No', 'Lokasyon', 'Başlık', 'Öncelik', 'Durum', 'Taşeron', 'Oluşturulma', 'Tamamlanma']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_no,
                    $order->location?->name,
                    $order->title,
                    $order->priority_label,
                    $order->status_label,
                    $order->subcontractor?->company_name,
                    $order->created_at?->format('d.m.Y H:i'),
                    $order->completed_at?->format('d.m.Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportStock(Request $request)
    {
        $movements = StockMovement::with(['warehouse', 'material', 'user'])
            ->when($request->warehouse_id, fn($q) => $q->where('warehouse_id', $request->warehouse_id))
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->get();

        $filename = 'stok-hareketleri-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($movements) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['Tarih', 'Depo', 'Malzeme', 'İşlem Türü', 'Miktar', 'Önceki Stok', 'Sonraki Stok', 'Kullanıcı', 'Referans No']);

            foreach ($movements as $m) {
                fputcsv($file, [
                    $m->created_at->format('d.m.Y H:i'),
                    $m->warehouse?->name,
                    $m->material?->name,
                    $m->type_label,
                    $m->quantity,
                    $m->quantity_before,
                    $m->quantity_after,
                    $m->user?->name,
                    $m->reference_no,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
