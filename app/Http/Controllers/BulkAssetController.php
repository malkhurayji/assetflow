<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BulkAssetController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['assign', 'delete', 'update-status', 'update-department'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:assets,id'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'status' => ['nullable', 'string'],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);

        $assets = Asset::whereIn('id', $data['ids'])->get();

        match ($data['action']) {
            'assign' => $this->bulkAssign($assets, $data),
            'delete' => $this->bulkDelete($assets),
            'update-status' => $this->bulkUpdateStatus($assets, $data),
            'update-department' => $this->bulkUpdateDepartment($assets, $data),
        };

        return redirect()->route('assets.index')->with('status', count($assets) . ' asset(s) updated.');
    }

    protected function bulkAssign($assets, array $data): void
    {
        foreach ($assets as $asset) {
            $this->authorize('update', $asset);
            $asset->update([
                'assigned_employee_id' => $data['employee_id'] ?? null,
                'status' => $data['employee_id'] ? 'assigned' : $asset->status,
            ]);
        }
    }

    protected function bulkDelete($assets): void
    {
        foreach ($assets as $asset) {
            $this->authorize('delete', $asset);
            $asset->delete();
        }
    }

    protected function bulkUpdateStatus($assets, array $data): void
    {
        foreach ($assets as $asset) {
            $this->authorize('update', $asset);
            $asset->update(['status' => $data['status']]);
        }
    }

    protected function bulkUpdateDepartment($assets, array $data): void
    {
        foreach ($assets as $asset) {
            $this->authorize('update', $asset);
            $asset->update(['department_id' => $data['department_id'] ?? null]);
        }
    }
}
