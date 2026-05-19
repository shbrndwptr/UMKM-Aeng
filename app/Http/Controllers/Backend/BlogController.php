<?php

namespace App\Http\Controllers\Backend;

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
        $blogs = Blog::paginate(20);

        $title = tr('delete') . ' ' . tr('blog') . '!';
        $text = tr('delete_confirm');
        confirmDelete($title, $text);

        return beView('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return beView('blogs.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'title'             => 'required|string|max:150',
            'slug'              => 'nullable|string|max:50|unique:blogs,slug',
            'short_description' => 'required|string|max:255',
            'content'           => 'required|string',
            'thumbnail'         => 'required|image|max:2048',
            'post_date'         => 'required|date',
            'status'            => 'required|in:Publish,Unpublish',
        ];

        $validated = $request->validate($rules);

        // Generate slug otomatis kalau kosong
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($request->title);
        }

        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        $validated['user_id'] = Auth::id();

        Blog::create($validated);

        return redirectTo('blogs.index', 'saved');
    }

    public function edit(Blog $blog)
    {
        return beView('blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $rules = [
            'title'             => 'required|string|max:150',
            'slug'              => 'nullable|string|max:50|unique:blogs,slug,' . $blog->id,
            'short_description' => 'required|string|max:255',
            'content'           => 'required|string',
            'thumbnail'         => 'nullable|image|max:2048',
            'post_date'         => 'required|date',
            'status'            => 'required|in:Publish,Unpublish',
        ];

        $validated = $request->validate($rules);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($request->title);
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        $blog->update($validated);

        return redirectTo('blogs.index', 'updated');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirectTo('blogs.index', 'deleted');
    }
}
