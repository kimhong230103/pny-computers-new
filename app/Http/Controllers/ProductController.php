<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::with(['category', 'creator', 'productImages'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'view' => 'nullable|integer',
            'slug' => 'nullable|string|max:255|unique:products',
            'status' => 'nullable|boolean',
            'category_id' => 'required|exists:categories,id',
            'original_price' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'qty' => 'nullable|integer|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        $data = [
            'name' => $request->name,
            'title' => $request->title,
            'description' => $request->description,
            'order' => $request->order ?? 0,
            'view' => $request->view ?? 0,
            'slug' => $request->slug ?? Str::slug($request->name),
            'status' => $request->status ?? true,
            'category_id' => $request->category_id,
            'created_by' => auth()->id(),
            'original_price' => $request->original_price,
            'price' => $request->price,
            'qty' => $request->qty ?? 0,
            'discount' => $request->discount ?? 0,
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('images/product', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $product = Product::create($data);

        return response()->json($product->load(['category', 'creator', 'productImages']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product->load(['category', 'creator', 'productImages']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'view' => 'nullable|integer',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'status' => 'nullable|boolean',
            'category_id' => 'required|exists:categories,id',
            'original_price' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'qty' => 'nullable|integer|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        $data = [
            'name' => $request->name,
            'title' => $request->title,
            'description' => $request->description,
            'order' => $request->order ?? $product->order,
            'view' => $request->view ?? $product->view,
            'slug' => $request->slug ?? Str::slug($request->name),
            'status' => $request->status ?? $product->status,
            'category_id' => $request->category_id,
            'original_price' => $request->original_price,
            'price' => $request->price,
            'qty' => $request->qty ?? $product->qty,
            'discount' => $request->discount ?? $product->discount,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete('images/product/' . $product->image);
            }

            // Store new image
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('images/product', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $product->update($data);

        return response()->json($product->load(['category', 'creator', 'productImages']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete('images/product/' . $product->image);
        }

        // Delete associated product images
        foreach ($product->productImages as $productImage) {
            if ($productImage->image) {
                Storage::disk('public')->delete('images/product/' . $productImage->image);
            }
            $productImage->delete();
        }

        $product->delete();

        return response()->noContent();
    }
}
