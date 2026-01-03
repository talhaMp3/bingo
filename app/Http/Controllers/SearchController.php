<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Get search suggestions
     */
    public function suggestions(Request $request)
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'products' => [],
            ]);
        }

        $products = Product::where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('short_description', 'LIKE', "%{$query}%")
                    ->orWhere('tags', 'LIKE', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function ($product) {
                $images = is_array($product->image) ? $product->image : json_decode($product->image, true);
                $image = !empty($images)
                    ? asset('storage/products/' . $images[0])
                    : asset('assets/images/default-product.png');

                return [
                    'id'    => $product->id,
                    'name'  => $product->name,
                    'slug'  => $product->slug,
                    'price' => number_format($product->discount_price > 0 ? $product->discount_price : $product->price, 2),
                    'image' => $image,
                ];
            });

        return response()->json([
            'success'  => true,
            'products' => $products,
        ]);
    }

    /**
     * Show search results page
     */
    public function index(Request $request)
    {
        $query = $request->input('q', '');
        $perPage = 12;

        $products = Product::where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('short_description', 'LIKE', "%{$query}%")
                    ->orWhere('long_description', 'LIKE', "%{$query}%")
                    ->orWhere('tags', 'LIKE', "%{$query}%");
            })
            ->with(['category', 'brand'])
            ->paginate($perPage);

        return view('frontend.search.index', [
            'products' => $products,
            'query'    => $query,
        ]);
    }
}
