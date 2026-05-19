<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\Umkm;
use App\Models\UmkmProduct;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UmkmProductController extends Controller
{
    public function index()
    {
        $products = UmkmProduct::forUmkm()->with(['umkm', 'unit'])->orderBy('umkm_id')->paginate(20);


        $title = tr('delete') . ' ' . tr('product') . '!';
        $text = tr('delete_confirm');
        confirmDelete($title, $text);

        return beView('umkm.products.index', compact('products'));
    }

    public function create()
    {
        $umkms = Umkm::where('status', 'Active')->get(['name', 'id']);
        $units = Unit::where('status', 'Active')->get(['name', 'id']);
        $categories = ProductCategory::where('status', 'Active')->get(['id', 'name']);

        return beView('umkm.products.create', compact('umkms', 'units', 'categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::guard('web')->user();

        $request->merge(['price' => clear_currency($request->price)]);

        $rules = [
            // 'umkm_id'       => 'required|exists:umkms,id',
            'category_id'       => 'required|exists:product_categories,id',
            'unit_id'       => 'required|exists:units,id',
            // 'sku'           => 'required|string|max:50|unique:umkm.products,sku',
            'name'          => 'required|string|max:255',
            'image'         => 'nullable|image|max:2048',
            'price'         => 'required|numeric|min:0',
            // 'tax_included'  => 'required|boolean',
            'status'        => 'required|in:Active,Inactive',
        ];

        if ($user->type === 'admin') {
            $rules['umkm_id'] = 'required|exists:umkms,id';
        }

        $validated = $request->validate($rules);

        // handle upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('umkm.products', 'public');
        }

        $validated['umkm_id'] = $request->umkm_id ?? auth('web')->user()->umkm_id;

        $validated['sku'] = generateSku($request->name);

        // dd($validated);

        UmkmProduct::create($validated);

        return redirectTo('umkm-products.index', 'saved');
    }

    public function edit(UmkmProduct $umkmProduct)
    {
        $umkms = Umkm::where('status', 'Active')->get(['name', 'id']);
        $units = Unit::where('status', 'Active')->get(['name', 'id']);
        $categories = ProductCategory::where('status', 'Active')->get(['id', 'name']);

        return beView('umkm.products.edit', compact('umkmProduct', 'umkms', 'units', 'categories'));
    }

    public function update(Request $request, UmkmProduct $umkmProduct)
    {
        $user = Auth::guard('web')->user();

        $request->merge(['price' => clear_currency($request->price)]);

        $rules = [
            // 'umkm_id'       => 'required|exists:umkms,id',
            'category_id'       => 'required|exists:product_categories,id',
            'unit_id'       => 'required|exists:units,id',
            // 'sku'           => 'required|string|max:50|unique:umkm.products,sku,' . $umkmProduct->id,
            'name'          => 'required|string|max:255',
            'image'         => 'nullable|image|max:2048',
            'price'         => 'required|numeric|min:0',
            // 'tax_included'  => 'required|boolean',
            'status'        => 'required|in:Active,Inactive',
        ];

        if ($user->type === 'admin') {
            $rules['umkm_id'] = 'required|exists:umkms,id';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('umkm.products', 'public');
        }

        $umkmProduct->update($validated);

        return redirectTo('umkm-products.index', 'updated');
    }

    public function destroy(UmkmProduct $umkmProduct)
    {
        $umkmProduct->delete();

        return redirectTo('umkm-products.index', 'deleted');
    }
}
