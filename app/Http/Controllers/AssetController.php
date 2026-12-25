<?php

namespace App\Http\Controllers;

use App\Enums\AssetStatus;
use App\Exports\AssetsExport;
use App\Http\Requests\AssetRequest;
use App\Imports\AssetsImport;
use App\Models\Asset;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AssetController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Asset::class, 'asset');
    }

    public function index(Request $request)
    {
        $assets = $this->filteredQuery($request)
            ->with(['department', 'vendor', 'assignedEmployee'])
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();
        $categories = Asset::query()->whereNotNull('category')->distinct()->pluck('category');
        $statuses = AssetStatus::cases();
        $employees = Employee::orderBy('name')->get();

        return view('assets.index', compact('assets', 'departments', 'categories', 'statuses', 'employees'));
    }

    public function create()
    {
        return view('assets.create', $this->formOptions());
    }

    public function store(AssetRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('asset-photos', 'public');
        }

        $asset = Asset::create($data);

        return redirect()->route('assets.show', $asset)->with('status', 'Asset created.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['department', 'vendor', 'assignedEmployee']);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', array_merge(['asset' => $asset], $this->formOptions()));
    }

    public function update(AssetRequest $request, Asset $asset)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('asset-photos', 'public');
        }

        $asset->update($data);

        return redirect()->route('assets.show', $asset)->with('status', 'Asset updated.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('assets.index')->with('status', 'Asset deleted.');
    }

    public function qrCode(Asset $asset)
    {
        $this->authorize('view', $asset);

        $svg = QrCode::size(240)->generate(route('assets.show', $asset));

        return response($svg)->header('Content-Type', 'image/svg+xml');
    }

    public function importForm()
    {
        $this->authorize('create', Asset::class);

        return view('assets.import');
    }

    public function import(Request $request)
    {
        $this->authorize('create', Asset::class);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx,xls'],
        ]);

        $import = new AssetsImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();

        if ($failures->isEmpty()) {
            return redirect()->route('assets.index')
                ->with('status', "Imported {$import->imported} asset(s).");
        }

        $plainFailures = $failures->map(fn ($failure) => [
            'row' => $failure->row(),
            'errors' => $failure->errors(),
        ]);

        return redirect()->route('assets.import-form')
            ->with('status', "Imported {$import->imported} asset(s), " . $failures->count() . ' row(s) skipped.')
            ->with('importFailures', $plainFailures);
    }

    public function template()
    {
        $this->authorize('create', Asset::class);

        $headers = [
            'asset_tag', 'serial_number', 'hostname', 'device_name', 'category',
            'manufacturer', 'model', 'cpu', 'ram', 'storage', 'gpu', 'operating_system',
            'mac_address', 'ip_address', 'purchase_date', 'purchase_cost', 'status',
            'department', 'vendor', 'building', 'floor', 'room', 'notes',
        ];

        $csv = implode(',', $headers) . "\n";

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="assets-import-template.csv"');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new AssetsExport($this->filteredQuery($request)),
            'assets-export-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    protected function filteredQuery(Request $request): Builder
    {
        return Asset::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->string('search');
                $query->where(function ($q) use ($term) {
                    $q->where('asset_tag', 'like', "%{$term}%")
                        ->orWhere('hostname', 'like', "%{$term}%")
                        ->orWhere('serial_number', 'like', "%{$term}%")
                        ->orWhere('device_name', 'like', "%{$term}%")
                        ->orWhere('manufacturer', 'like', "%{$term}%")
                        ->orWhere('model', 'like', "%{$term}%")
                        ->orWhere('mac_address', 'like', "%{$term}%")
                        ->orWhere('ip_address', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', $request->integer('department_id')));
    }

    protected function formOptions(): array
    {
        return [
            'departments' => Department::orderBy('name')->get(),
            'vendors' => Vendor::orderBy('name')->get(),
            'employees' => Employee::orderBy('name')->get(),
            'statuses' => AssetStatus::cases(),
        ];
    }
}
