<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Logo storage path relative to /public
     */
    private string $logoPath = 'logo';

    /**
     * Ensure the /public/logo directory exists.
     */
    private function ensureLogoDirectory(): void
    {
        $dir = public_path($this->logoPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    /**
     * Save an uploaded logo to /public/logo and return the filename.
     */
    private function storeLogo(\Illuminate\Http\UploadedFile $image): string
    {
        $this->ensureLogoDirectory();

        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path($this->logoPath), $imageName);

        return $imageName;
    }

    /**
     * Delete a logo file from /public/logo.
     */
    private function deleteLogo(string $filename): void
    {
        $filePath = public_path($this->logoPath . '/' . $filename);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    /**
     * Get next order value (max + 1).
     */
    public function maxOrder()
    {
        $max = Brand::max('order') ?? 0;
        return response()->json(['next_order' => $max + 1]);
    }

    /**
     * Display a paginated listing of brands.
     *
     * Query params:
     *   page      (int)    – current page (default 1)
     *   per_page  (int)    – items per page (default 10)
     *   search    (string) – filter by name or slug
     *   sort_by   (string) – column to sort by (default: id)
     *   sort_dir  (string) – asc | desc (default: asc)
     */
    public function index(Request $request)
    {
        $query = Brand::with('creator');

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

        // If per_page not provided, return all
        if (!$request->has('per_page')) {
            return response()->json($query->get());
        }

        $perPage = (int) $request->input('per_page');

        $brands = $query->paginate($perPage);

        return response()->json([
            'data'          => $brands->items(),
            'total'         => $brands->total(),
            'per_page'      => $brands->perPage(),
            'current_page'  => $brands->currentPage(),
            'last_page'     => $brands->lastPage(),
        ]);
    }

    /**
     * Store a newly created brand.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'logo'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'order'  => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'name'       => $request->name,
            'order'      => $request->order ?? 0,
            'status'     => $request->status ?? true,
            'created_by' => auth()->id(),
            'slug'       => Str::slug($request->name),
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeLogo($request->file('logo'));
        }

        $brand = Brand::create($data);

        return response()->json($brand->load('creator'), 201);
    }

    /**
     * Display the specified brand.
     */
    public function show(Brand $brand)
    {
        return $brand->load('creator');
    }

    /**
     * Update the specified brand.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'logo'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'order'  => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'name'   => $request->name,
            'order'  => $request->order ?? $brand->order,
            'status' => $request->status ?? $brand->status,
            'slug'   => Str::slug($request->name),
        ];

        if ($request->hasFile('logo')) {
            // Remove old logo first
            if ($brand->logo) {
                $this->deleteLogo($brand->logo);
            }
            $data['logo'] = $this->storeLogo($request->file('logo'));
        }

        $brand->update($data);

        return response()->json($brand->load('creator'));
    }

    /**
     * Remove the specified brand.
     */
    public function destroy(Brand $brand)
    {
        if ($brand->logo) {
            $this->deleteLogo($brand->logo);
        }

        $brand->delete();

        return response()->noContent();
    }
}