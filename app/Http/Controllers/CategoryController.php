<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('posts.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:categories,name',
            'slug' => 'required|max:255|unique:categories,slug',
        ]);
        $validated['slug'] = Str::slug($validated['slug']);
        Category::create($validated);

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')->with('success', 'Category successfully created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $id,
            'slug' => 'required|max:255|unique:categories,slug,' . $id,
        ]);
        $validated['slug'] = Str::slug($validated['slug']);
        $category = Category::findOrFail($id);
        $category->update($validated);

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')->with('success', 'Category successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')->with('success', 'Category successfully deleted.');
    }
}
