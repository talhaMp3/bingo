<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function store(Request $request)
    {
        try {
            if (!auth('customer')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to add items to cart',
                ], 401);
            }

            $data = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
                'quantity'   => ['nullable', 'integer', 'min:1'],
                'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            ]);

            $customer = auth('customer')->user();
            $qty = $data['quantity'] ?? 1;

            $product = Product::where('id', $data['product_id'])
                ->where('status', 'active')
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not available',
                ], 404);
            }

            // Check stock based on variant or product
            if (isset($data['variant_id'])) {
                $variant = ProductVariant::find($data['variant_id']);
                if (!$variant || $variant->stock_quantity < $qty) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient stock available',
                    ], 400);
                }
            } elseif ($product->stock_quantity < $qty) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock available',
                ], 400);
            }

            $cartItem = Cart::where('user_id', $customer->id)
                ->where('product_id', $data['product_id'])
                ->where('variant_id', $data['variant_id'] ?? null)
                ->first();

            if ($cartItem) {
                $newQuantity = $cartItem->qty + $qty;

                // Check stock for updated quantity
                $stockLimit = isset($data['variant_id'])
                    ? ProductVariant::find($data['variant_id'])->stock_quantity
                    : $product->stock_quantity;

                if ($stockLimit < $newQuantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot add more items. Stock limit reached',
                    ], 400);
                }

                $cartItem->update(['qty' => $newQuantity]);
            } else {
                $price = 0;

                if (isset($data['variant_id'])) {
                    $variant = ProductVariant::find($data['variant_id']);
                    $price = $variant->discount_price ?? $variant->price;
                } else {
                    $price = $product->discount_price ?? $product->price;
                }

                Cart::create([
                    'user_id'    => $customer->id,
                    'price'      => $price,
                    'product_id' => $data['product_id'],
                    'variant_id' => $data['variant_id'] ?? null,
                    'qty'        => $qty,
                ]);
            }

            $cartCount = Cart::where('user_id', $customer->id)->sum('qty');

            return response()->json([
                'success'    => true,
                'message'    => 'Product added to cart successfully!',
                'cart_count' => $cartCount,
            ]);
        } catch (\Exception $e) {
            Log::error('Cart Add Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to add product to cart',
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

        $count = Cart::where('user_id', auth('customer')->id())->sum('qty');

        return response()->json([
            'success' => true,
            'count'   => $count,
        ]);
    }

    public function getItems()
    {
        if (!auth('customer')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $customer = auth('customer')->user();
        $cartItems = Cart::with(['product', 'variant'])
            ->where('user_id', $customer->id)
            ->get();

        $items = $cartItems->map(function ($item) {
            $product = $item->product;
            $variant = $item->variant;

            // Product images: already array
            $images = $product->image ?? [];
            $image  = !empty($images)
                ? asset('storage/products/' . $images[0])
                : asset('assets/images/placeholder.jpg');

            // Variant image overrides product image if present
            if ($variant && $variant->image) {
                $variantImages = $variant->image ?? [];
                $variantImages = json_decode($variant->image ?? '[]', true) ?? [];
                $firstImage = $variantImages[0] ?? 'placeholder.jpg';
                if (!empty($firstImage)) {
                    $image = asset('storage/products/' . $firstImage);
                }
            }

            return [
                'id'      => $item->id,
                'name'    => $product->name,
                'variant' => $variant ? $variant->variant_name : null,
                'price'   => $item->price,
                'qty'     => $item->qty,
                'image'   => $image,
            ];
        });


        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->qty;
        });

        return response()->json([
            'success'  => true,
            'items'    => $items,
            'subtotal' => $subtotal,
        ]);
    }

    public function index()
    {
        if (!auth('customer')->check()) {
            return redirect()->route('home')->with('error', 'Please login to view cart');
        }

        $customer = auth('customer')->user();
        $cartItems = Cart::with(['product', 'variant'])
            ->where('user_id', $customer->id)
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->qty;
        });

        return view('frontend.cart.index', compact('cartItems', 'subtotal'));
    }

    public function update(Request $request, $id)
    {
        if (!auth('customer')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $customer = auth('customer')->user();
        $cartItem = Cart::where('user_id', $customer->id)->findOrFail($id);

        // Check stock
        if ($cartItem->variant_id) {
            $stock = ProductVariant::find($cartItem->variant_id)->stock_quantity;
        } else {
            $stock = $cartItem->product->stock_quantity;
        }

        if ($stock < $data['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock available',
            ], 400);
        }

        $cartItem->update(['qty' => $data['quantity']]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
        ]);
    }

    public function destroy($id)
    {
        if (!auth('customer')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $customer = auth('customer')->user();
        $cartItem = Cart::where('user_id', $customer->id)->findOrFail($id);
        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
        ]);
    }
}
