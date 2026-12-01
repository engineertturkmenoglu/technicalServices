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

        $monthlyOrders = $subcontractor->workOrders()
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, count(*) as total, sum(status = "completed") as completed')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at) DESC, MONTH(created_at) DESC')
            ->limit(12)
            ->get();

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
