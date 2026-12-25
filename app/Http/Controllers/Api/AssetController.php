<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssetRequest;
use App\Http\Resources\AssetResource;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Asset::class, 'asset');
    }

    public function index(Request $request)
    {
        $assets = Asset::with(['department', 'vendor', 'assignedEmployee'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', $request->integer('department_id')))
            ->paginate($request->integer('per_page', 25));

        return AssetResource::collection($assets);
    }

    public function store(AssetRequest $request)
    {
        $asset = Asset::create($request->validated());

        return new AssetResource($asset);
    }

    public function show(Asset $asset)
    {
        $asset->load(['department', 'vendor', 'assignedEmployee']);

        return new AssetResource($asset);
    }

    public function update(AssetRequest $request, Asset $asset)
    {
        $asset->update($request->validated());

        return new AssetResource($asset);
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return response()->json(null, 204);
    }
}
