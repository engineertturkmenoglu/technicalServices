<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\StockLevel;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'open_orders'      => WorkOrder::whereNotIn('status', ['completed', 'cancelled'])->count(),
            'completed_today'  => WorkOrder::where('status', 'completed')
                                    ->whereDate('completed_at', today())->count(),
            'overdue_orders'   => WorkOrder::where('sla_breached', true)
                                    ->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'critical_stocks'  => StockLevel::whereColumn('quantity', '<=', 'min_quantity')
                                    ->where('min_quantity', '>', 0)->count(),
        ];

        $recentOrders = WorkOrder::with(['location', 'subcontractor'])
            ->latest()
            ->limit(10)
            ->get();

        $ordersByStatus = WorkOrder::whereNotIn('status', ['completed', 'cancelled'])
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $ordersByPriority = WorkOrder::whereNotIn('status', ['completed', 'cancelled'])
            ->select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->pluck('count', 'priority');

        return view('dashboard', compact('stats', 'recentOrders', 'ordersByStatus', 'ordersByPriority'));
    }
}
