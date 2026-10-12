<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class ShopDetailController extends Controller
{
    public function index(string $productSlug, ?string $productVariant = null)
    {
        try {
            if (!$productSlug) {
                return response()->view('frontend.errors.404', [], 404);
            }

            $customerId = auth('customer')->id();

            $product = Product::with(['category', 'brand', 'variants', 'wishlists'])
                ->where('slug', $productSlug)
                ->where('status', 'active')
                ->first();

            if (!$product) {
                return response()->view('frontend.errors.404', [], 404);
            }

            // 1) Resolve selected variant (by SKU in URL)
            $selectedVariant = null;



            if ($productVariant) {
                $selectedVariant = $product->variants()
                    ->where('status', 'active')
                    ->get()
                    ->first(function ($variant) use ($productVariant) {
                        return Str::slug($variant->variant_name) === $productVariant;
                    });

                if (!$selectedVariant) {
                    return redirect()->route('shop.product', [
                        'productSlug' => $product->slug
                    ]);
                }
            }


            // 2) Compute wishlist flag using product_id + variant_id
            $isInWishlist = false;

            if ($customerId) {
                $wishlistQuery = $product->wishlists()
                    ->where('user_id', $customerId);

                if ($selectedVariant) {
                    // variant-level wishlist: product + this variant
                    $wishlistQuery->where('variant_id', $selectedVariant->id);
                } else {
                    // product-level wishlist: product only (variant_id NULL)
                    $wishlistQuery->whereNull('variant_id');
                }

                $isInWishlist = $wishlistQuery->exists();
            }

            // expose to Blade
            $product->is_in_wishlist = $isInWishlist;

            return view('frontend.shop-detail', compact('product', 'selectedVariant'));
        } catch (\Throwable $th) {
            return response()->view('frontend.errors.404', [], 404);
        }
    }
}
