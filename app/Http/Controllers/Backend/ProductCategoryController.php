<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ProductCategory::paginate(20);

        $title = 'Delete category!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);

        return beView('product-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return beView('product-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ]);

        ProductCategory::create($validated);

        return redirectTo('product-categories.index', 'saved');
    }

    public function show(ProductCategory $productCategory)
    {
        return beView('product-categories.show', compact('productCategory'));
    }

    public function edit(ProductCategory $productCategory)
    {
        // dd($productCategory);
        return beView('product-categories.edit', compact('productCategory'));
    }

    public function update(Request $request, ProductCategory $productCategory)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ]);

        $productCategory->update($validated);

        return redirectTo('product-categories.index', 'updated');
    }

    public function destroy(ProductCategory $productCategory)
    {
        $productCategory->delete();

        return redirectTo('product-categories.index', 'deleted');
    }
}
