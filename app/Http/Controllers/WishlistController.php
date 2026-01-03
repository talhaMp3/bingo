<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WishlistController extends Controller
{
    public function store(Request $request)
    {
        try {
            if (!auth('customer')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to manage wishlist',
                ], 401);
            }

            $data = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
                'variant_id' => ['nullable', 'integer', 'min:1'],
            ]);

            $customer = auth('customer')->user();

            $product = Product::where('id', $data['product_id'])
                ->where('status', 'active')
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not available',
                ], 404);
            }

            // Find existing wishlist entry
            $wishlistItem = Wishlist::where('user_id', $customer->id)
                ->where('product_id', $data['product_id'])
                ->where('variant_id', $data['variant_id'] ?? null)
                ->first();

            if ($wishlistItem) {
                // REMOVE WISHLIST ITEM
                $wishlistItem->delete();

                $wishlistCount = Wishlist::where('user_id', $customer->id)->count();

                return response()->json([
                    'success'         => true,
                    'message'         => 'Product removed from wishlist',
                    'wishlist_count'  => $wishlistCount,
                    'is_in_wishlist'  => false,
                ]);
            }

            // ADD TO WISHLIST
            Wishlist::create([
                'user_id'    => $customer->id,
                'product_id' => $data['product_id'],
                'variant_id' => $data['variant_id'] ?? null,
            ]);

            $wishlistCount = Wishlist::where('user_id', $customer->id)->count();

            return response()->json([
                'success'         => true,
                'message'         => 'Product added to wishlist',
                'wishlist_count'  => $wishlistCount,
                'is_in_wishlist'  => true,
            ]);
        } catch (\Exception $e) {
            Log::error('Wishlist Toggle Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Wishlist action failed',
            ], 500);
        }
    }

    public function getCount()
    {
        if (!auth('customer')->check()) {
            return response()->json([
                'success' => true,
                'count'   => 0,
            ]);
        }

        $count = Wishlist::where('user_id', auth('customer')->id())->count();

        return response()->json([
            'success' => true,
            'count'   => $count,
        ]);
    }

    public function index()
    {
        $customer = auth('customer')->user();

        $wishlistItems = Wishlist::with(['product', 'variant'])
            ->where('user_id', $customer->id)
            ->get();

        // dd($wishlistItems);

        return view('frontend.wishlist', compact('wishlistItems'));
    }

    public function destroy($id)
    {
        $customer = auth('customer')->user();

        // Remove SINGLE item
        $wishlistItem = Wishlist::where('user_id', $customer->id)
            ->where('id', $id)
            ->firstOrFail();

        $wishlistItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from wishlist',
        ]);
    }

    // OPTIONAL: Clear all wishlist items for logged-in customer
    public function clear()
    {
        $customer = auth('customer')->user();

        Wishlist::where('user_id', $customer->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'All items removed from wishlist',
        ]);
    }
}
