<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class ShopController extends Controller
{
    /**
     * Recursively collect category + all descendant category IDs
     */
    private function getAllCategoryIds(Category $category): array
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getAllCategoryIds($child));
        }

        return $ids;
    }

    public function index(Request $request, ?string $categorySlug = null)
    {
        try {
            $userId = auth('customer')->id();
            $searchQuery = $request->input('search', '');

            // Base query
            $query = Product::active()
                ->with(['category', 'brand'])
                ->when($userId, function ($q) use ($userId) {
                    $q->withExists([
                        'wishlists as is_in_wishlist' => function ($qq) use ($userId) {
                            $qq->where('user_id', $userId);
                        },
                        'carts as is_in_cart' => function ($qq) use ($userId) {
                            $qq->where('user_id', $userId);
                        },
                    ]);
                });

            $category = null;

            // Search handling
            if (!empty($searchQuery)) {
                $query->where(function ($q) use ($searchQuery) {
                    $q->where('name', 'LIKE', "%{$searchQuery}%")
                        ->orWhere('short_description', 'LIKE', "%{$searchQuery}%")
                        ->orWhere('long_description', 'LIKE', "%{$searchQuery}%")
                        ->orWhere('tags', 'LIKE', "%{$searchQuery}%");
                });
            } else {
                // $query->where('is_featured', 1);
            }

            // Category + all children
            if ($categorySlug) {
                $category = Category::where('slug', $categorySlug)
                    ->where('status', 'active')
                    ->with('children')
                    ->first();

                if ($category) {
                    $categoryIds = $this->getAllCategoryIds($category);
                    $query->whereIn('category_id', $categoryIds);
                }
            }

            $featuredProducts = $query->latest()->paginate(20);
// dd($featuredProducts);
            return view('frontend.shop', [
                'featuredProducts' => $featuredProducts,
                'category'         => $category,
                'searchQuery'      => $searchQuery,
            ]);
        } catch (\Throwable $e) {
            Log::error('Shop index error', [
                'message'       => $e->getMessage(),
                'category_slug' => $categorySlug,
                'search_query'  => $request->input('search'),
                'user_id'       => auth('customer')->id(),
            ]);

            return response()->view('frontend.errors.404', [], 404);
        }
    }

    public function category(?string $categorySlug = null)
    {
        try {
            $userId = auth('customer')->id();

            $query = Product::active()
                // ->where('is_featured', 1)
                ->with(['category', 'brand'])
                ->when($userId, function ($q) use ($userId) {
                    $q->withExists([
                        'wishlists as is_in_wishlist' => function ($qq) use ($userId) {
                            $qq->where('user_id', $userId);
                        },
                        'carts as is_in_cart' => function ($qq) use ($userId) {
                            $qq->where('user_id', $userId);
                        },
                    ]);
                });

            $category = null;

            if ($categorySlug) {
                $category = Category::where('slug', $categorySlug)
                    ->where('status', 'active')
                    ->with('children')
                    ->first();

                if (!$category) {
                    abort(404);
                }

                $categoryIds = $this->getAllCategoryIds($category);
                $query->whereIn('category_id', $categoryIds);
            }

            $featuredProducts = $query->latest()->paginate(20);
            // dd($featuredProducts);
            return view('frontend.shop', [
                'featuredProducts' => $featuredProducts,
                'category'         => $category,
            ]);
        } catch (\Throwable $e) {
            Log::error('Shop category error', [
                'message'       => $e->getMessage(),
                'category_slug' => $categorySlug,
                'user_id'       => auth('customer')->id(),
            ]);

            return response()->view('frontend.errors.404', [], 404);
        }
    }
}
