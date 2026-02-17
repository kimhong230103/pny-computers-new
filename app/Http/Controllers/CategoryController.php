<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Category::with('creator')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'order' => $request->order ?? 0,
            'status' => $request->status ?? true,
            'created_by' => auth()->id(),
            'slug' => Str::slug($request->name),
        ]);

        return response()->json($category->load('creator'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return $category->load('creator');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $category->update([
            'name' => $request->name,
            'order' => $request->order ?? $category->order,
            'status' => $request->status ?? $category->status,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json($category->load('creator'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->noContent();
    }
}
