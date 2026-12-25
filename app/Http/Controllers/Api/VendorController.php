<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VendorResource;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Vendor::class);

        return VendorResource::collection(Vendor::orderBy('name')->paginate(50));
    }

    public function show(Vendor $vendor)
    {
        $this->authorize('view', $vendor);

        return new VendorResource($vendor);
    }
}
