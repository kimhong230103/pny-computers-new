<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Get next order value (max + 1).
     */
    public function maxOrder()
    {
        $max = Category::max('order') ?? 0;
        return response()->json(['next_order' => $max + 1]);
    }

    /**
     * Display a paginated listing of categories.
     */
    public function index(Request $request)
    {
        $query = Category::with(['creator', 'brands']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'asc'));
        $sortDir = in_array($sortDir, ['asc', 'desc']) ? $sortDir : 'asc';

        $allowedSorts = ['id', 'name', 'slug', 'order', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir);
        }

        // If per_page not provided or 0, return all
        if (!$request->has('per_page') || $request->input('per_page') == 0) {
            return response()->json($query->get());
        }

        $perPage = (int) $request->input('per_page');

        $categories = $query->paginate($perPage);

        return response()->json([
            'data'         => $categories->items(),
            'total'        => $categories->total(),
            'per_page'     => $categories->perPage(),
            'current_page' => $categories->currentPage(),
            'last_page'    => $categories->lastPage(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'order'     => 'nullable|integer',
            'status'    => 'nullable|boolean',
            'brand_ids' => 'nullable|array',
            'brand_ids.*' => 'exists:brands,id',
        ]);

        $category = Category::create([
            'name'       => $request->name,
            'order'      => $request->order ?? 0,
            'status'     => $request->status ?? true,
            'created_by' => auth()->id(),
            'slug'       => Str::slug($request->name),
        ]);

        // Save category-brand relationships
        if (!empty($request->brand_ids)) {
            $records = array_map(fn($brandId) => [
                'category_id' => $category->id,
                'brand_id'    => $brandId,
                'created_by'  => auth()->id(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ], $request->brand_ids);

            CategoryBrand::insert($records);
        }

        return response()->json($category->load(['creator', 'brands']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return $category->load(['creator', 'brands']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'order'       => 'nullable|integer',
            'status'      => 'nullable|boolean',
            'brand_ids'   => 'nullable|array',
            'brand_ids.*' => 'exists:brands,id',
        ]);

        $category->update([
            'name'   => $request->name,
            'order'  => $request->order ?? $category->order,
            'status' => $request->status ?? $category->status,
            'slug'   => Str::slug($request->name),
        ]);

        // Sync category-brand relationships
        CategoryBrand::where('category_id', $category->id)->delete();

        if (!empty($request->brand_ids)) {
            $records = array_map(fn($brandId) => [
                'category_id' => $category->id,
                'brand_id'    => $brandId,
                'created_by'  => auth()->id(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ], $request->brand_ids);

            CategoryBrand::insert($records);
        }

        return response()->json($category->load(['creator', 'brands']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Remove related category-brand records
        CategoryBrand::where('category_id', $category->id)->delete();

        $category->delete();

        return response()->noContent();
    }
}