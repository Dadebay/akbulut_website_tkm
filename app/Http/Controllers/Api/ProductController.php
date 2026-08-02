<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function index(Request $request)
    {
        $category_id = null;
        $categoryIds = collect();
        $searchQuery = trim($request->get('q', ''));

        if ($request->has('category_id')) {

            $category_id = $request->get('category_id');

            $categoryIds->push($category_id);

            if (Category::find($category_id)->children->count()) {
                foreach (Category::find($category_id)->children as $ch) {
                    $categoryIds->push($ch->id);
                    if (Category::find($ch->id)->children->count()) {
                        foreach (Category::find($ch->id)->children as $childrush) {
                            $categoryIds->push($childrush->id);
                        }
                    }
                }
            }
        }

        $query = count($categoryIds) > 0
            ? Product::whereIn('category_id', $categoryIds)
            : Product::orderBy('created_at', 'desc');

        // Optional name search filter
        if (mb_strlen($searchQuery) >= 2) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('name_tk', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('name_ru', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('name_en', 'LIKE', "%{$searchQuery}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $products = $query->paginate($perPage);

        return count($products) ? ProductResource::collection($products) : [];
    }

    public function show($id)
    {
        try {

            $dwdwd = Product::whereId($id)->firstOrFail();
        } catch (ModelNotFoundException $e) {

            return response()->json(['error' => 'Product not found'], 400);
        }

        return new ProductResource($dwdwd);
    }

    /**
     * Search products by name across all languages.
     * GET /api/search?q=vinyl&lang=en
     */
    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (mb_strlen($query) < 1) {
            return response()->json(['data' => []]);
        }

        try {
            $products = Product::where(function ($q) use ($query) {
                $q->where('name_tk', 'LIKE', "%{$query}%")
                  ->orWhere('name_ru', 'LIKE', "%{$query}%")
                  ->orWhere('name_en', 'LIKE', "%{$query}%");
            })->limit(12)->get();

            return ProductResource::collection($products);
        } catch (\Exception $e) {
            return response()->json(['data' => [], 'error' => 'Search unavailable'], 200);
        }
    }

}
