<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Subcontractor;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class SubcontractorController extends Controller
{
    public function index(Request $request)
    {
        $query = Subcontractor::withCount(['technicians', 'workOrders'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('company_name', 'like', "%{$request->search}%")
                  ->orWhere('tax_number', 'like', "%{$request->search}%");
            });
        }

        $subcontractors = $query->paginate(20)->withQueryString();

        return view('subcontractors.index', compact('subcontractors'));
    }

    public function create()
    {
        return view('subcontractors.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateSubcontractor($request);
        Subcontractor::create($data);

        return redirect()->route('subcontractors.index')->with('success', 'Taşeron eklendi.');
    }

    public function show(Subcontractor $subcontractor)
    {
        $subcontractor->load(['technicians', 'payments']);

        $recentOrders = $subcontractor->workOrders()
            ->with('location')
            ->latest()
            ->limit(10)
            ->get();

        return view('subcontractors.show', compact('subcontractor', 'recentOrders'));
    }

    public function edit(Subcontractor $subcontractor)
    {
        return view('subcontractors.edit', compact('subcontractor'));
    }

    public function update(Request $request, Subcontractor $subcontractor)
    {
        $data = $this->validateSubcontractor($request, $subcontractor->id);
        $subcontractor->update($data);

        return redirect()->route('subcontractors.show', $subcontractor)->with('success', 'Taşeron güncellendi.');
    }

    public function destroy(Subcontractor $subcontractor)
    {
        $subcontractor->delete();
        return redirect()->route('subcontractors.index')->with('success', 'Taşeron silindi.');
    }

    public function performance(Subcontractor $subcontractor)
    {
        $stats = [
            'total_orders'     => $subcontractor->workOrders()->count(),
            'completed_orders' => $subcontractor->workOrders()->where('status', 'completed')->count(),
            'cancelled_orders' => $subcontractor->workOrders()->where('status', 'cancelled')->count(),
            'open_orders'      => $subcontractor->workOrders()->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'avg_closure_hours'=> $subcontractor->avg_closure_hours,
            'sla_breached'     => $subcontractor->workOrders()->where('sla_breached', true)->count(),
        ];

        // Son 12 ay, ay bazında (veritabanından bağımsız: gruplama PHP tarafında).
        $monthlyOrders = $subcontractor->workOrders()
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get(['created_at', 'status'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))
            ->sortKeysDesc()
            ->map(fn ($rows, $ym) => (object) [
                'year'      => (int) substr($ym, 0, 4),
                'month'     => (int) substr($ym, 5, 2),
                'total'     => $rows->count(),
                'completed' => $rows->where('status', 'completed')->count(),
            ])
            ->values();

        return view('subcontractors.performance', compact('subcontractor', 'stats', 'monthlyOrders'));
    }

    private function validateSubcontractor(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'company_name'    => 'required|string|max:255',
            'tax_number'      => 'required|string|max:20|unique:subcontractors,tax_number,' . $ignoreId,
            'tax_office'      => 'nullable|string|max:100',
            'contact_name'    => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
            'service_regions' => 'nullable|array',
            'expertise_areas' => 'nullable|array',
            'contract_start'  => 'nullable|date',
            'contract_end'    => 'nullable|date|after_or_equal:contract_start',
            'status'          => 'required|in:active,passive,suspended',
            'notes'           => 'nullable|string',
        ]);
    }
}
