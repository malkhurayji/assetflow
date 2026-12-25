<?php

namespace App\Http\Controllers;

use App\Enums\AssetStatus;
use App\Enums\RepairStatus;
use App\Http\Requests\RepairTicketRequest;
use App\Models\Asset;
use App\Models\RepairTicket;
use App\Models\Vendor;

class RepairTicketController extends Controller
{
    public function index(Asset $asset)
    {
        $this->authorize('viewAny', RepairTicket::class);

        $tickets = $asset->repairTickets()->with(['vendor', 'reporter'])->paginate(10);

        return view('repair-tickets.index', compact('asset', 'tickets'));
    }

    public function create(Asset $asset)
    {
        $this->authorize('create', RepairTicket::class);

        $vendors = Vendor::orderBy('name')->get();
        $statuses = RepairStatus::cases();

        return view('repair-tickets.create', compact('asset', 'vendors', 'statuses'));
    }

    public function store(RepairTicketRequest $request, Asset $asset)
    {
        $this->authorize('create', RepairTicket::class);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('repair-photos', 'public');
        }

        $data['reported_by'] = $request->user()->id;

        if (RepairStatus::from($data['status'])->isClosed()) {
            $data['closed_at'] = now();
        }

        $ticket = $asset->repairTickets()->create($data);

        $this->syncAssetStatus($asset, $ticket->status);

        return redirect()->route('assets.show', $asset)->with('status', 'Repair ticket opened.');
    }

    public function edit(Asset $asset, RepairTicket $repairTicket)
    {
        $this->authorize('update', $repairTicket);

        $vendors = Vendor::orderBy('name')->get();
        $statuses = RepairStatus::cases();

        return view('repair-tickets.edit', compact('asset', 'repairTicket', 'vendors', 'statuses'));
    }

    public function update(RepairTicketRequest $request, Asset $asset, RepairTicket $repairTicket)
    {
        $this->authorize('update', $repairTicket);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('repair-photos', 'public');
        }

        $newStatus = RepairStatus::from($data['status']);
        $data['closed_at'] = $newStatus->isClosed() ? ($repairTicket->closed_at ?? now()) : null;

        $repairTicket->update($data);

        $this->syncAssetStatus($asset, $newStatus);

        return redirect()->route('assets.show', $asset)->with('status', 'Repair ticket updated.');
    }

    public function destroy(Asset $asset, RepairTicket $repairTicket)
    {
        $this->authorize('delete', $repairTicket);

        $repairTicket->delete();

        return redirect()->route('assets.show', $asset)->with('status', 'Repair ticket deleted.');
    }

    protected function syncAssetStatus(Asset $asset, RepairStatus $status): void
    {
        if (! $status->isClosed()) {
            $asset->update(['status' => AssetStatus::Repair]);

            return;
        }

        if ($asset->status === AssetStatus::Repair) {
            $asset->update(['status' => AssetStatus::Available]);
        }
    }
}
