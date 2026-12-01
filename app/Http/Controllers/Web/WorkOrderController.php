<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Subcontractor;
use App\Models\SubcontractorTechnician;
use App\Models\WorkOrder;
use App\Models\WorkOrderStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkOrder::with(['location', 'subcontractor', 'technician', 'createdBy'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('subcontractor_id')) {
            $query->where('assigned_subcontractor_id', $request->subcontractor_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_no', 'like', "%{$request->search}%")
                  ->orWhere('title', 'like', "%{$request->search}%");
            });
        }

        $orders      = $query->paginate(20)->withQueryString();
        $locations   = Location::where('is_active', true)->orderBy('name')->get();
        $subcontractors = Subcontractor::where('status', 'active')->orderBy('company_name')->get();

        return view('work-orders.index', compact('orders', 'locations', 'subcontractors'));
    }

    public function create()
    {
        $locations      = Location::where('is_active', true)->orderBy('name')->get();
        $subcontractors = Subcontractor::where('status', 'active')->orderBy('company_name')->get();

        return view('work-orders.create', compact('locations', 'subcontractors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'nullable|string|max:100',
            'priority'    => 'required|in:urgent,normal,planned',
            'sla_hours'   => 'nullable|integer|min:1',
        ]);

        $data['created_by'] = Auth::id();

        if (! empty($data['sla_hours'])) {
            $data['sla_due_at'] = now()->addHours($data['sla_hours']);
        }

        $order = WorkOrder::create($data);

        $this->logStatusChange($order, null, 'pending', 'İş emri oluşturuldu.');

        return redirect()->route('work-orders.show', $order)->with('success', "İş emri {$order->order_no} oluşturuldu.");
    }

    public function show(WorkOrder $workOrder)
    {
        $workOrder->load(['location', 'subcontractor', 'technician', 'createdBy', 'statusLogs.user', 'attachments.uploadedBy', 'materials.material']);
        $subcontractors = Subcontractor::where('status', 'active')->orderBy('company_name')->get();

        return view('work-orders.show', compact('workOrder', 'subcontractors'));
    }

    public function edit(WorkOrder $workOrder)
    {
        $locations      = Location::where('is_active', true)->orderBy('name')->get();
        $subcontractors = Subcontractor::where('status', 'active')->orderBy('company_name')->get();

        return view('work-orders.edit', compact('workOrder', 'locations', 'subcontractors'));
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'nullable|string|max:100',
            'priority'    => 'required|in:urgent,normal,planned',
            'sla_hours'   => 'nullable|integer|min:1',
        ]);

        $workOrder->update($data);

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'İş emri güncellendi.');
    }

    public function destroy(WorkOrder $workOrder)
    {
        $workOrder->delete();
        return redirect()->route('work-orders.index')->with('success', 'İş emri silindi.');
    }

    public function updateStatus(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'status'                  => 'required|in:pending,assigned,en_route,started,completed,cancelled',
            'assigned_subcontractor_id' => 'nullable|exists:subcontractors,id',
            'assigned_technician_id'  => 'nullable|exists:subcontractor_technicians,id',
            'note'                    => 'nullable|string',
            'cancel_reason'           => 'nullable|string',
        ]);

        $oldStatus = $workOrder->status;
        $updates   = ['status' => $data['status']];

        if ($data['status'] === 'assigned') {
            $updates['assigned_subcontractor_id'] = $data['assigned_subcontractor_id'] ?? null;
            $updates['assigned_technician_id']    = $data['assigned_technician_id'] ?? null;
            $updates['assigned_at']               = now();
            if ($workOrder->sla_hours && empty($workOrder->sla_due_at)) {
                $updates['sla_due_at'] = now()->addHours($workOrder->sla_hours);
            }
        }

        if ($data['status'] === 'started')    { $updates['started_at']   = now(); }
        if ($data['status'] === 'cancelled')  { $updates['cancel_reason'] = $data['cancel_reason'] ?? null; }

        $workOrder->update($updates);

        if ($workOrder->isSlaBreached()) {
            $workOrder->update(['sla_breached' => true]);
        }

        $this->logStatusChange($workOrder, $oldStatus, $data['status'], $data['note'] ?? null);

        return back()->with('success', 'İş emri durumu güncellendi.');
    }

    public function showClose(WorkOrder $workOrder)
    {
        return view('work-orders.close', compact('workOrder'));
    }

    public function close(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'closure_notes'       => 'required|string',
            'customer_approved_by'=> 'required|string|max:255',
        ]);

        $workOrder->update([
            'status'               => 'completed',
            'closure_notes'        => $data['closure_notes'],
            'customer_approved_by' => $data['customer_approved_by'],
            'customer_approved_at' => now(),
            'completed_at'         => now(),
        ]);

        $this->logStatusChange($workOrder, $workOrder->status, 'completed', $data['closure_notes']);

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'İş emri kapatıldı.');
    }

    private function logStatusChange(WorkOrder $order, ?string $from, string $to, ?string $note): void
    {
        WorkOrderStatusLog::create([
            'work_order_id' => $order->id,
            'user_id'       => Auth::id(),
            'from_status'   => $from,
            'to_status'     => $to,
            'note'          => $note,
        ]);
    }
}
