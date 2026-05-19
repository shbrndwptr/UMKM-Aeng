<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::latest()->paginate(10);

        $title = 'Delete unit!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);

        return beView('units.index', compact('units'));
    }

    public function create()
    {
        return beView('units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ]);

        Unit::create($validated);

        return redirectTo('units.index', 'saved');
    }

    public function show(Unit $unit)
    {
        return beView('units.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        return beView('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ]);

        $unit->update($validated);

        return redirectTo('units.index', 'updated');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirectTo('units.index', 'deleted');
    }
}
