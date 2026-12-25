<?php

namespace App\Http\Controllers;

use App\Enums\AssetStatus;
use App\Enums\RepairStatus;
use App\Models\Asset;
use App\Models\Consumable;
use App\Models\MaintenanceRecord;
use App\Models\RepairTicket;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $cards = [
            'total' => Asset::count(),
            'assigned' => Asset::where('status', AssetStatus::Assigned)->count(),
            'available' => Asset::where('status', AssetStatus::Available)->count(),
            'repair' => Asset::where('status', AssetStatus::Repair)->count(),
            'retired' => Asset::where('status', AssetStatus::Retired)->count(),
            'warranty_expiring' => Asset::whereNotNull('warranty_expiration')
                ->whereBetween('warranty_expiration', [Carbon::today(), Carbon::today()->addDays(90)])
                ->count(),
            'missing_info' => Asset::where(function ($query) {
                $query->whereNull('serial_number')
                    ->orWhereNull('category')
                    ->orWhereNull('manufacturer')
                    ->orWhereNull('department_id');
            })->count(),
            'repairs_waiting' => RepairTicket::whereIn('status', [
                RepairStatus::Open->value,
                RepairStatus::WaitingParts->value,
                RepairStatus::InProgress->value,
            ])->count(),
            'low_stock' => Consumable::whereColumn('current_quantity', '<=', 'minimum_quantity')->count(),
        ];

        $assetsByDepartment = Asset::query()
            ->join('departments', 'departments.id', '=', 'assets.department_id')
            ->selectRaw('departments.name as label, count(*) as total')
            ->groupBy('departments.name')
            ->orderByDesc('total')
            ->get();

        $assetsByStatus = Asset::query()
            ->selectRaw('status as label, count(*) as total')
            ->groupBy('status')
            ->get()
            ->map(fn ($row) => ['label' => AssetStatus::from($row->label->value ?? $row->label)->label(), 'total' => $row->total]);

        $assetsByCategory = Asset::query()
            ->whereNotNull('category')
            ->selectRaw('category as label, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $assetsByManufacturer = Asset::query()
            ->whereNotNull('manufacturer')
            ->selectRaw('manufacturer as label, count(*) as total')
            ->groupBy('manufacturer')
            ->orderByDesc('total')
            ->get();

        $upcomingWarranty = Asset::whereNotNull('warranty_expiration')
            ->whereBetween('warranty_expiration', [Carbon::today(), Carbon::today()->addDays(90)])
            ->orderBy('warranty_expiration')
            ->with('department')
            ->limit(8)
            ->get();

        $recentAssets = Asset::orderByDesc('created_at')->limit(8)->get();

        $recentMaintenance = MaintenanceRecord::with(['asset', 'technician'])
            ->orderByDesc('performed_at')
            ->limit(6)
            ->get();

        $openRepairTickets = RepairTicket::with(['asset', 'vendor'])
            ->whereIn('status', [RepairStatus::Open->value, RepairStatus::WaitingParts->value, RepairStatus::InProgress->value])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $lowStockConsumables = Consumable::whereColumn('current_quantity', '<=', 'minimum_quantity')
            ->orderBy('current_quantity')
            ->limit(8)
            ->get();

        $recentActivity = Activity::with('causer')
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'cards',
            'assetsByDepartment',
            'assetsByStatus',
            'assetsByCategory',
            'assetsByManufacturer',
            'upcomingWarranty',
            'recentAssets',
            'recentMaintenance',
            'openRepairTickets',
            'recentActivity',
            'lowStockConsumables',
        ));
    }
}
