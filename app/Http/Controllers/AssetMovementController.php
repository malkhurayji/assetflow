<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetMovementRequest;
use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Department;

class AssetMovementController extends Controller
{
    public function index(Asset $asset)
    {
        $this->authorize('viewAny', AssetMovement::class);

        $movements = $asset->movements()->with('performer')->paginate(10);

        return view('asset-movements.index', compact('asset', 'movements'));
    }

    public function create(Asset $asset)
    {
        $this->authorize('create', AssetMovement::class);

        $departments = Department::orderBy('name')->get();

        return view('asset-movements.create', compact('asset', 'departments'));
    }

    public function store(AssetMovementRequest $request, Asset $asset)
    {
        $this->authorize('create', AssetMovement::class);

        $data = $request->validated();

        $fromLocation = $asset->locationLabel();

        $asset->update([
            'department_id' => $data['department_id'] ?? null,
            'building' => $data['building'] ?? null,
            'floor' => $data['floor'] ?? null,
            'room' => $data['room'] ?? null,
        ]);

        $asset->refresh();

        $asset->movements()->create([
            'performed_by' => $request->user()->id,
            'from_location' => $fromLocation,
            'to_location' => $asset->locationLabel(),
            'reason' => $data['reason'] ?? null,
            'notes' => $data['notes'] ?? null,
            'moved_at' => $data['moved_at'],
        ]);

        return redirect()->route('assets.show', $asset)->with('status', 'Movement recorded.');
    }
}
