<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Content;
use App\Models\Banner;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard/stats
     */
    public function stats()
    {
        return response()->json([
            'totalCategories' => Category::count(),
            'totalBrands'     => Brand::count(),
            'totalProducts'   => Product::count(),
            'totalContents'   => Content::count(),
            'totalBanners'    => Banner::count(),
            'totalUsers'      => User::count(),
        ]);
    }

    /**
     * GET /api/dashboard/recent-products?per_page=5
     */
    public function recentProducts(Request $request)
    {
        $perPage = (int) ($request->per_page ?? 5);

        // Use productImages relationship (not images)
        $products = Product::with(['category', 'productImages' => function ($q) {
            $q->limit(1);
        }])->latest()->take($perPage)->get();

        return response()->json([
            'data'  => $products,
            'total' => Product::count(),
        ]);
    }

    /**
     * GET /api/dashboard/summary
     * Returns product counts grouped by category for charts.
     */
    public function summary()
    {
        // Products by category
        $productsByCategory = Category::withCount('products')
            ->having('products_count', '>', 0)
            ->orderByDesc('products_count')
            ->get(['id', 'name', 'products_count']);

        // Total brands count (products don't have direct brand_id in this system)
        $totalBrands = Brand::count();

        return response()->json([
            'productsByCategory' => $productsByCategory,
            'totalBrands'       => $totalBrands,
        ]);
    }

    /**
     * GET /api/dashboard/teams-users
     */
    public function teamsWithUsers()
    {
        // Return empty array as teams don't exist in this system
        return response()->json([]);
    }

    /**
     * GET /api/dashboard/chart-data
     */
    public function chartData(Request $request)
    {
        $labels        = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $scoreData     = array_fill(0, 12, 0);
        $improveData   = array_fill(0, 12, 0);

        return response()->json([
            'labels'          => $labels,
            'scores'          => $scoreData,
            'improvements'    => $improveData,
            'improvementList' => [],
        ]);
    }
}

