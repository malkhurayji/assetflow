<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsumableRequest;
use App\Models\Consumable;
use App\Models\Vendor;

class ConsumableController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Consumable::class, 'consumable');
    }

    public function index()
    {
        $consumables = Consumable::with('vendor')->orderBy('item_name')->paginate(15);

        return view('consumables.index', compact('consumables'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();

        return view('consumables.create', compact('vendors'));
    }

    public function store(ConsumableRequest $request)
    {
        Consumable::create($request->validated());

        return redirect()->route('consumables.index')->with('status', 'Consumable added.');
    }

    public function show(Consumable $consumable)
    {
        $consumable->load('vendor');

        return view('consumables.show', compact('consumable'));
    }

    public function edit(Consumable $consumable)
    {
        $vendors = Vendor::orderBy('name')->get();

        return view('consumables.edit', compact('consumable', 'vendors'));
    }

    public function update(ConsumableRequest $request, Consumable $consumable)
    {
        $consumable->update($request->validated());

        return redirect()->route('consumables.index')->with('status', 'Consumable updated.');
    }

    public function destroy(Consumable $consumable)
    {
        $consumable->delete();

        return redirect()->route('consumables.index')->with('status', 'Consumable deleted.');
    }
}
