<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::withCount('workOrders');

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        $locations = $query->paginate(30)->withQueryString();
        $cities    = Location::distinct()->orderBy('city')->pluck('city');

        return view('locations.index', compact('locations', 'cities'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateLocation($request);
        Location::create($data);

        return redirect()->route('locations.index')->with('success', 'Lokasyon eklendi.');
    }

    public function show(Location $location)
    {
        $recentOrders = $location->workOrders()->with(['subcontractor', 'technician'])->latest()->limit(10)->get();
        return view('locations.show', compact('location', 'recentOrders'));
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $data = $this->validateLocation($request, $location->id);
        $location->update($data);

        return redirect()->route('locations.show', $location)->with('success', 'Lokasyon güncellendi.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('locations.index')->with('success', 'Lokasyon silindi.');
    }

    private function validateLocation(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50|unique:locations,code,' . $ignoreId,
            'city'          => 'required|string|max:100',
            'district'      => 'nullable|string|max:100',
            'address'       => 'required|string',
            'latitude'      => 'nullable|numeric|between:-90,90',
            'longitude'     => 'nullable|numeric|between:-180,180',
            'contact_name'  => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active'     => 'boolean',
        ]);
    }
}
