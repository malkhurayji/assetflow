<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceRecordRequest;
use App\Models\Asset;
use App\Models\MaintenanceRecord;
use App\Models\User;

class MaintenanceRecordController extends Controller
{
    public function index(Asset $asset)
    {
        $this->authorize('viewAny', MaintenanceRecord::class);

        $records = $asset->maintenanceRecords()->with('technician')->paginate(10);

        return view('maintenance-records.index', compact('asset', 'records'));
    }

    public function create(Asset $asset)
    {
        $this->authorize('create', MaintenanceRecord::class);

        $technicians = User::role(['IT Technician', 'Administrator'])->orderBy('name')->get();

        return view('maintenance-records.create', compact('asset', 'technicians'));
    }

    public function store(MaintenanceRecordRequest $request, Asset $asset)
    {
        $this->authorize('create', MaintenanceRecord::class);

        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('maintenance-attachments', 'public');
        }

        $data['technician_id'] = $data['technician_id'] ?? $request->user()->id;

        $asset->maintenanceRecords()->create($data);

        return redirect()->route('assets.show', $asset)->with('status', 'Maintenance record added.');
    }

    public function edit(Asset $asset, MaintenanceRecord $maintenanceRecord)
    {
        $this->authorize('update', $maintenanceRecord);

        $technicians = User::role(['IT Technician', 'Administrator'])->orderBy('name')->get();

        return view('maintenance-records.edit', compact('asset', 'maintenanceRecord', 'technicians'));
    }

    public function update(MaintenanceRecordRequest $request, Asset $asset, MaintenanceRecord $maintenanceRecord)
    {
        $this->authorize('update', $maintenanceRecord);

        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('maintenance-attachments', 'public');
        }

        $maintenanceRecord->update($data);

        return redirect()->route('assets.show', $asset)->with('status', 'Maintenance record updated.');
    }

    public function destroy(Asset $asset, MaintenanceRecord $maintenanceRecord)
    {
        $this->authorize('delete', $maintenanceRecord);

        $maintenanceRecord->delete();

        return redirect()->route('assets.show', $asset)->with('status', 'Maintenance record deleted.');
    }
}
