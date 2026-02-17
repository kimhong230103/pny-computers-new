<?php

namespace App\Http\Controllers;

use App\Models\CategoryBrand;
use Illuminate\Http\Request;

class CategoryBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CategoryBrand::with(['category', 'brand', 'creator'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $categoryBrand = CategoryBrand::create([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'created_by' => auth()->id(),
        ]);

        return response()->json($categoryBrand->load(['category', 'brand', 'creator']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoryBrand $categoryBrand)
    {
        return $categoryBrand->load(['category', 'brand', 'creator']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoryBrand $categoryBrand)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $categoryBrand->update([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
        ]);

        return response()->json($categoryBrand->load(['category', 'brand', 'creator']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoryBrand $categoryBrand)
    {
        $categoryBrand->delete();

        return response()->noContent();
    }
}
