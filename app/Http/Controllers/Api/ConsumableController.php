<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConsumableResource;
use App\Models\Consumable;

class ConsumableController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Consumable::class);

        return ConsumableResource::collection(Consumable::with('vendor')->orderBy('item_name')->paginate(50));
    }

    public function show(Consumable $consumable)
    {
        $this->authorize('view', $consumable);

        $consumable->load('vendor');

        return new ConsumableResource($consumable);
    }
}
