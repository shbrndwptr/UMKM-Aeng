<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\WaterUsagePrice;
use Illuminate\Http\Request;

class WaterUsagePriceController extends Controller
{
    public function index()
    {
        $waterUsagePrices = WaterUsagePrice::with('unit')->latest()->paginate(10);
        return beView('water-usage-prices.index', compact('waterUsagePrices'));
    }

    public function create()
    {
        $units = Unit::all();
        return beView('water-usage-prices.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->merge(['price' => clear_currency($request->price)]);

        $validated = $request->validate([
            'volume'      => 'required|numeric|min:0',
            'unit_id'     => 'required|exists:units,id',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        WaterUsagePrice::create($validated);

        return redirectTo('water-usage-prices.index', 'saved');
    }

    public function show(WaterUsagePrice $waterUsagePrice)
    {
        return beView('water-usage-prices.show', compact('waterUsagePrice'));
    }

    public function edit(WaterUsagePrice $waterUsagePrice)
    {
        $units = Unit::all();
        return beView('water-usage-prices.edit', compact('waterUsagePrice', 'units'));
    }

    public function update(Request $request, WaterUsagePrice $waterUsagePrice)
    {
        $request->merge(['price' => clear_currency($request->price)]);
        $validated = $request->validate([
            'volume'      => 'required|numeric|min:0',
            'unit_id'     => 'required|exists:units,id',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $waterUsagePrice->update($validated);

        return redirectTo('water-usage-prices.index', 'updated');
    }

    public function destroy(WaterUsagePrice $waterUsagePrice)
    {
        $waterUsagePrice->delete();

        return redirectTo('water-usage-prices.index', 'deleted');
    }
}
