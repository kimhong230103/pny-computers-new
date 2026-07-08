<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    private string $imagePath = 'banner';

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
        $max = Banner::max('order') ?? 0;
        return response()->json(['next_order' => $max + 1]);
    }

    /**
     * Display a paginated listing of banners.
     *
     * Query params:
     *   page      (int)    – current page (default 1)
     *   per_page  (int)    – items per page (default 10)
     *   search    (string) – filter by type or description
     *   sort_by   (string) – column to sort (default: id)
     *   sort_dir  (string) – asc | desc (default: asc)
     */
    public function index(Request $request)
    {
        $query = Banner::query();

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'asc'));
        $sortDir = in_array($sortDir, ['asc', 'desc']) ? $sortDir : 'asc';

        $allowedSorts = ['id', 'type', 'order', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir);
        }

        // If per_page not provided, return all
        if (!$request->has('per_page')) {
            return response()->json($query->get());
        }

        $perPage = (int) $request->input('per_page');

        $banners = $query->paginate($perPage);

        return response()->json([
            'data'         => $banners->items(),
            'total'        => $banners->total(),
            'per_page'     => $banners->perPage(),
            'current_page' => $banners->currentPage(),
            'last_page'    => $banners->lastPage(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'type'        => 'required|in:1,2',
            'description' => 'nullable|string',
            'order'       => 'nullable|integer',
            'status'      => 'nullable|boolean',
        ]);

        $data = [
            'type'        => $request->type,
            'description' => $request->description ?? '',
            'order'       => $request->order ?? 0,
            'status'      => $request->status ?? true,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $banner = Banner::create($data);

        return response()->json($banner, 201);
    }

    public function show(Banner $banner)
    {
        return $banner;
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'type'        => 'required|in:1,2',
            'description' => 'nullable|string',
            'order'       => 'nullable|integer',
            'status'      => 'nullable|boolean',
        ]);

        $data = [
            'type'        => $request->type,
            'description' => $request->description ?? '',
            'order'       => $request->order ?? $banner->order,
            'status'      => $request->status ?? $banner->status,
        ];

        if ($request->hasFile('image')) {
            if ($banner->image) {
                $this->deleteImage($banner->image);
            }
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $banner->update($data);

        return response()->json($banner);
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image) {
            $this->deleteImage($banner->image);
        }

        $banner->delete();

        return response()->noContent();
    }
}