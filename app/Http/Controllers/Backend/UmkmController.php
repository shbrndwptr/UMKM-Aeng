<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::latest()->paginate(20);

        $title = 'Delete Umkm!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);

        return beView('umkm.umkms.index', compact('umkms'));
    }

    public function create()
    {
        return beView('umkm.umkms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:50|unique:umkms,code',
            'name'        => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:5140',
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('umkm', 'public');
        }

        Umkm::create($validated);

        return redirectTo('umkms.index', 'saved');
    }

    public function show(Umkm $umkm)
    {
        return beView('umkm.umkms.show', compact('umkm'));
    }

    public function edit(Umkm $umkm)
    {
        return beView('umkm.umkms.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            // 'code'        => 'required|string|max:50|unique:umkms,code,' . $umkm->id,
            'name'        => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:5140',
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ]);

        if ($request->hasFile('image')) {
            if ($umkm->image) {
                Storage::disk('public')->delete($umkm->image);
            }
            $validated['image'] = $request->file('image')->store('umkm', 'public');
        }

        $umkm->update($validated);

        return redirectTo('umkms.index', 'updated');
    }

    public function destroy(Umkm $umkm)
    {
        if ($umkm->image) {
            Storage::disk('public')->delete($umkm->image);
        }

        $umkm->delete();

        return redirectTo('umkms.index', 'deleted');
    }
}
