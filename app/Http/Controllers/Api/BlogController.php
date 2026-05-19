<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::select('id', 'slug', 'title', 'short_description', 'post_date', 'user_id', 'thumbnail')->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List of Blogs',
            'data'    => $blogs
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $rules = [
    //         'title'             => 'required|string|max:150',
    //         'slug'              => 'nullable|string|max:50|unique:blogs,slug',
    //         'short_description' => 'required|string|max:255',
    //         'content'           => 'required|string',
    //         'thumbnail'         => 'nullable|image|max:2048',
    //         'post_date'         => 'required|date',
    //         'status'            => 'required|in:Publish,Unpublish',
    //     ];

    //     $validated = $request->validate($rules);

    //     // auto slug kalau kosong
    //     if (empty($validated['slug'])) {
    //         $validated['slug'] = Str::slug($request->title);
    //     }

    //     if ($request->hasFile('thumbnail')) {
    //         $validated['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
    //     }

    //     $validated['user_id'] = Auth::id();

    //     $blog = Blog::create($validated);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Blog created successfully',
    //         'data'    => $blog
    //     ], 201);
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $blog = Blog::where('slug', $slug)->first();
        // dd('test');
        return response()->json([
            'success' => true,
            'message' => 'Blog details',
            'data'    => $blog
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Blog $blog)
    // {
    //     $rules = [
    //         'title'             => 'required|string|max:150',
    //         'slug'              => 'nullable|string|max:50|unique:blogs,slug,' . $blog->id,
    //         'short_description' => 'required|string|max:255',
    //         'content'           => 'required|string',
    //         'thumbnail'         => 'nullable|image|max:2048',
    //         'post_date'         => 'required|date',
    //         'status'            => 'required|in:Publish,Unpublish',
    //     ];

    //     $validated = $request->validate($rules);

    //     if (empty($validated['slug'])) {
    //         $validated['slug'] = Str::slug($request->title);
    //     }

    //     if ($request->hasFile('thumbnail')) {
    //         $validated['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
    //     }

    //     $blog->update($validated);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Blog updated successfully',
    //         'data'    => $blog
    //     ]);
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(Blog $blog)
    // {
    //     $blog->delete();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Blog deleted successfully'
    //     ]);
    // }
}
