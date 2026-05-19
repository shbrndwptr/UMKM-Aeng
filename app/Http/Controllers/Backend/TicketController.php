<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Unit;
use Illuminate\Http\Request;

use function Laravel\Prompts\clear;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $tickets = Ticket::when($search, function ($q) use ($search) {
            $q->where('name', 'like', "%$search%");
        })->with('unit')->latest()->paginate(20);

        $title = tr('delete').' '.tr('ticket').'!';
        $text = tr('delete_confirm');
        confirmDelete($title, $text);

        return beView('tickets.index', compact('tickets', 'search'));
    }

    public function create()
    {
        $units = Unit::all();
        return beView('tickets.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->merge(['price' => clear_currency($request->price)]);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tickets,code',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            // 'unit_id' => 'required|exists:units,id',
            'description' => 'nullable|string',
            'tax_included' => 'nullable|boolean',
            'status' => 'required|in:Active,Inactive',
        ]);

        Ticket::create($validated);

        return redirectTo('tickets.index', 'saved');
    }

    public function show(Ticket $ticket)
    {
        return beView('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $units = Unit::all();
        return beView('tickets.edit', compact('ticket', 'units'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->merge(['price' => clear_currency($request->price)]);

        $validated = $request->validate([
            // 'code' => 'required|string|max:50|unique:tickets,code,' . $ticket->id,
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            // 'unit_id' => 'required|exists:units,id',
            'description' => 'nullable|string',
            'tax_included' => 'nullable|boolean',
            'status' => 'required|in:Active,Inactive',
        ]);

        $ticket->update($validated);

        return redirectTo('tickets.index', 'updated');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirectTo('users.index', 'deleted');
        // return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
