<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private string $imagePath = 'product';

    private function ensureImageDirectory(): void
    {
        $dir = public_path($this->imagePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    private function storeImage(\Illuminate\Http\UploadedFile $image): string
    {
        $this->ensureImageDirectory();
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path($this->imagePath), $imageName);
        return $imageName;
    }

    private function deleteImage(string $filename): void
    {
        $filePath = public_path($this->imagePath . '/' . $filename);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    /**
     * Get next order value (max + 1).
     */
    public function maxOrder()
    {
        $max = Product::max('order') ?? 0;
        return response()->json(['next_order' => $max + 1]);
    }

    /**
     * Display a paginated listing of products.
     *
     * Query params:
     *   page        (int)    – current page (default 1)
     *   per_page    (int)    – items per page, omit for all
     *   search      (string) – filter by name or slug
     *   category_id (int)    – filter by category
     *   sort_by     (string) – column to sort (default: id)
     *   sort_dir    (string) – asc | desc (default: asc)
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'creator', 'productImages']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Sort
        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'asc'));
        $sortDir = in_array($sortDir, ['asc', 'desc']) ? $sortDir : 'asc';

        $allowedSorts = ['id', 'name', 'slug', 'order', 'price', 'original_price', 'qty', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir);
        }

        // If per_page not provided, return all
        if (!$request->has('per_page')) {
            return response()->json($query->get());
        }

        $perPage = (int) $request->input('per_page');
        $products = $query->paginate($perPage);

        return response()->json([
            'data'         => $products->items(),
            'total'        => $products->total(),
            'per_page'     => $products->perPage(),
            'current_page' => $products->currentPage(),
            'last_page'    => $products->lastPage(),
        ]);
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'title'          => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'extra_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description'    => 'nullable|string',
            'order'          => 'nullable|integer',
            'view'           => 'nullable|integer',
            'status'         => 'nullable|boolean',
            'category_id'    => 'required|exists:categories,id',
            'original_price' => 'nullable|numeric|min:0',
            'price'          => 'nullable|numeric|min:0',
            'qty'            => 'nullable|integer|min:0',
            'discount'       => 'nullable|numeric|min:0|max:100',
        ]);

        $data = [
            'name'           => $request->name,
            'title'          => $request->title,
            'description'    => $request->description,
            'order'          => $request->order ?? 0,
            'view'           => $request->view ?? 0,
            'slug'           => Str::slug($request->name),
            'status'         => $request->status ?? true,
            'category_id'    => $request->category_id,
            'created_by'     => auth()->id(),
            'original_price' => $request->original_price,
            'price'          => $request->price,
            'qty'            => $request->qty ?? 0,
            'discount'       => $request->discount ?? 0,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $product = Product::create($data);

        // Store extra product images
        if ($request->hasFile('extra_images')) {
            foreach ($request->file('extra_images') as $extraImage) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $this->storeImage($extraImage),
                ]);
            }
        }

        return response()->json($product->load(['category', 'creator', 'productImages']), 201);
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        return $product->load(['category', 'creator', 'productImages']);
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'title'          => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'extra_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description'    => 'nullable|string',
            'order'          => 'nullable|integer',
            'view'           => 'nullable|integer',
            'status'         => 'nullable|boolean',
            'category_id'    => 'required|exists:categories,id',
            'original_price' => 'nullable|numeric|min:0',
            'price'          => 'nullable|numeric|min:0',
            'qty'            => 'nullable|integer|min:0',
            'discount'       => 'nullable|numeric|min:0|max:100',
        ]);

        $data = [
            'name'           => $request->name,
            'title'          => $request->title,
            'description'    => $request->description,
            'order'          => $request->order ?? $product->order,
            'view'           => $request->view ?? $product->view,
            'slug'           => Str::slug($request->name),
            'status'         => $request->status ?? $product->status,
            'category_id'    => $request->category_id,
            'original_price' => $request->original_price,
            'price'          => $request->price,
            'qty'            => $request->qty ?? $product->qty,
            'discount'       => $request->discount ?? $product->discount,
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                $this->deleteImage($product->image);
            }
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $product->update($data);

        // Append new extra images (does not delete existing ones)
        if ($request->hasFile('extra_images')) {
            foreach ($request->file('extra_images') as $extraImage) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $this->storeImage($extraImage),
                ]);
            }
        }

        return response()->json($product->load(['category', 'creator', 'productImages']));
    }

    /**
     * Remove the specified product and all its images.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            $this->deleteImage($product->image);
        }

        foreach ($product->productImages as $productImage) {
            $this->deleteImage($productImage->image);
            $productImage->delete();
        }

        $product->delete();

        return response()->noContent();
    }

    /**
     * Delete a single product image.
     */
    public function destroyImage(ProductImage $productImage)
    {
        $this->deleteImage($productImage->image);
        $productImage->delete();

        return response()->noContent();
    }
}