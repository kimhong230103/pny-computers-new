<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Brand::with('creator')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'order' => $request->order ?? 0,
            'status' => $request->status ?? true,
            'created_by' => auth()->id(),
            'slug' => Str::slug($request->name),
        ];

        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('images/brand', $imageName, 'public');
            $data['logo'] = $imageName;
        }

        $brand = Brand::create($data);

        return response()->json($brand->load('creator'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        return $brand->load('creator');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'order' => $request->order ?? $brand->order,
            'status' => $request->status ?? $brand->status,
            'slug' => Str::slug($request->name),
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($brand->logo) {
                Storage::disk('public')->delete('images/brand/' . $brand->logo);
            }

            // Store new logo
            $image = $request->file('logo');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('images/brand', $imageName, 'public');
            $data['logo'] = $imageName;
        }

        $brand->update($data);

        return response()->json($brand->load('creator'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        // Delete logo if exists
        if ($brand->logo) {
            Storage::disk('public')->delete('images/brand/' . $brand->logo);
        }

        $brand->delete();

        return response()->noContent();
    }
}
