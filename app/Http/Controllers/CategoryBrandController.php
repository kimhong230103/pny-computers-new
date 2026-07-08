<?php

namespace App\Http\Controllers;

use App\Models\CategoryBrand;
use Illuminate\Http\Request;

class CategoryBrandController extends Controller
{
    /**
     * Display a paginated listing of category-brand relationships.
     *
     * Query params:
     *   page      (int)    – current page (default 1)
     *   per_page  (int)    – items per page (default 10)
     *   search    (string) – filter by category or brand name
     *   sort_by   (string) – column to sort (default: id)
     *   sort_dir  (string) – asc | desc (default: asc)
     */
    public function index(Request $request)
    {
        $query = CategoryBrand::with(['category', 'brand', 'creator']);

        // Search by related category or brand name
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('category', fn($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('brand',    fn($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        // Filter by category
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by brand
        if ($brandId = $request->input('brand_id')) {
            $query->where('brand_id', $brandId);
        }

        // Sort
        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'asc'));
        $sortDir = in_array($sortDir, ['asc', 'desc']) ? $sortDir : 'asc';

        $allowedSorts = ['id', 'category_id', 'brand_id', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir);
        }

        // If per_page not provided, return all
        if (!$request->has('per_page')) {
            return response()->json($query->get());
        }

        $perPage = (int) $request->input('per_page');

        $result = $query->paginate($perPage);

        return response()->json([
            'data'         => $result->items(),
            'total'        => $result->total(),
            'per_page'     => $result->perPage(),
            'current_page' => $result->currentPage(),
            'last_page'    => $result->lastPage(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id'    => 'required|exists:brands,id',
        ]);

        $categoryBrand = CategoryBrand::create([
            'category_id' => $request->category_id,
            'brand_id'    => $request->brand_id,
            'created_by'  => auth()->id(),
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
            'brand_id'    => 'required|exists:brands,id',
        ]);

        $categoryBrand->update([
            'category_id' => $request->category_id,
            'brand_id'    => $request->brand_id,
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