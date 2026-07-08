<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    /**
     * GET /api/contents/max-order?type=1
     * Returns the current max order and next available order for a given type.
     */
    public function maxOrder(Request $request)
    {
        $request->validate([
            'type' => 'required|integer|in:1,2,3',
        ]);

        $max = Content::where('type', $request->type)->max('order') ?? 0;

        return response()->json([
            'max_order'  => $max,
            'next_order' => $max + 1,
        ]);
    }

    /**
     * GET /api/contents
     *
     * Query params:
     *   page     (int)    – current page; omit to return all
     *   per_page (int)    – items per page
     *   search   (string) – filter by title
     *   type     (int)    – filter by type (1/2/3)
     *   sort_by  (string) – column to sort (default: id)
     *   sort_dir (string) – asc|desc (default: asc)
     */
    public function index(Request $request)
    {
        $query = Content::query();

        // Search by title
        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Sort
        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'asc'));
        $sortDir = in_array($sortDir, ['asc', 'desc']) ? $sortDir : 'asc';

        $allowed = ['id', 'type', 'title', 'order', 'status', 'created_at'];
        if (in_array($sortBy, $allowed)) {
            $query->orderBy($sortBy, $sortDir);
        }

        // No per_page → return all (used by Vue client-side filter fallback)
        if (!$request->has('per_page')) {
            return response()->json($query->get());
        }

        $perPage   = (int) $request->input('per_page');
        $paginated = $query->paginate($perPage);

        return response()->json([
            'data'         => $paginated->items(),
            'total'        => $paginated->total(),
            'per_page'     => $paginated->perPage(),
            'current_page' => $paginated->currentPage(),
            'last_page'    => $paginated->lastPage(),
        ]);
    }

    /**
     * POST /api/contents
     */
    public function store(Request $request)
    {
        $request->validate([
            'type'        => 'required|integer|in:1,2,3',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'order'       => 'nullable|integer',
            'status'      => 'nullable|boolean',
        ]);

        $content = Content::create([
            'type'        => $request->type,
            'title'       => $request->title,
            'description' => $request->description,
            'order'       => $request->order ?? 0,
            'status'      => $request->status ?? true,
        ]);

        return response()->json($content, 201);
    }

    /**
     * GET /api/contents/{content}
     */
    public function show(Content $content)
    {
        return response()->json($content);
    }

    /**
     * PUT /api/contents/{content}
     */
    public function update(Request $request, Content $content)
    {
        $request->validate([
            'type'        => 'required|integer|in:1,2,3',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'order'       => 'nullable|integer',
            'status'      => 'nullable|boolean',
        ]);

        $content->update([
            'type'        => $request->type,
            'title'       => $request->title,
            'description' => $request->description,
            'order'       => $request->order ?? $content->order,
            'status'      => $request->status ?? $content->status,
        ]);

        return response()->json($content);
    }

    /**
     * DELETE /api/contents/{content}
     */
    public function destroy(Content $content)
    {
        $content->delete();

        return response()->noContent();
    }
}