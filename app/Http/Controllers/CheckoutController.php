<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Razorpay\Api\Api;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\OrderItem;
use App\Models\CouponUsage;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;



class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::guard('customer')->user();

        if (!$user) {
            return redirect()->route('customer.login')->with('error', 'Please login to continue checkout');
        }

        // Get saved addresses
        $savedAddresses = CustomerAddress::where('user_id', $user->id)
            ->orderBy('is_default', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Get cart items with product details
        $cartItems = Cart::with(['product.category', 'variant'])
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('success', 'Your cart is empty');
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = $item->variant
                ? ($item->variant->discount_price ?: $item->variant->price)
                : ($item->product->discount_price ?: $item->product->price);
            $subtotal += $price * $item->qty;
        }

        // $taxRate = 0.18; // 18% GST
        $taxRate = 0; // 18% GST

        $taxAmount = $subtotal * $taxRate;
        $totalAmount = $subtotal + $taxAmount;

        return view('frontend.checkout', compact(
            'savedAddresses',
            'cartItems',
            'subtotal',
            'taxAmount',
            'totalAmount'
        ));
    }

    public function saveAddress(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        $user = Auth::guard('customer')->user();

        // If setting as default, remove default from other addresses
        if ($request->is_default) {
            CustomerAddress::where('user_id', $user->id)
                ->update(['is_default' => 0]);
        }

        $address = CustomerAddress::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country ?? 'India',
            'postal_code' => $request->postal_code,
            'is_default' => $request->is_default ? 1 : 0,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Address saved successfully',
            'address_id' => $address->id
        ]);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'subtotal' => 'required|numeric'
        ]);

        $coupon = Coupon::where('code', $request->coupon_code)
            ->where('status', 'active')
            ->where('valid_from', '<=', now())
            ->where('valid_to', '>=', now())
            ->where('min_order_value', '<=', $request->subtotal)
            ->first();

        if (!$coupon) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired coupon'
            ]);
        }

        // Calculate discount
        if ($coupon->discount_type === 'percentage') {
            $discount = ($request->subtotal * $coupon->amount) / 100;
            if ($coupon->max_discount && $discount > $coupon->max_discount) {
                $discount = $coupon->max_discount;
            }
        } else {
            $discount = $coupon->amount;
        }

        $discount = min($discount, $request->subtotal);

        return response()->json([
            'status' => 'success',
            'discount' => $discount,
            'coupon_id' => $coupon->id,
            'message' => 'Coupon applied successfully'
        ]);
    }

    public function createOrder(Request $request)
    {
        $user = Auth::guard('customer')->user();

        $request->validate([
            'payment_method' => 'required|in:online,cod',
        ]);

        try {
            DB::beginTransaction();

            $cartItems = Cart::with(['product', 'variant'])
                ->where('user_id', $user->id)
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Your cart is empty',
                ]);
            }

            $shippingAddress = $this->getShippingAddress($request, $user->id);
            if ($shippingAddress['status'] === 'error') {
                return response()->json($shippingAddress);
            }

            // subtotal
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $price = $item->variant
                    ? ($item->variant->discount_price ?: $item->variant->price)
                    : ($item->product->discount_price ?: $item->product->price);

                $subtotal += $price * $item->qty;
            }

            // coupon
            $discount = 0;
            $couponId = null;
            if ($request->coupon_code) {
                $couponResult = $this->applyCouponInternal($request->coupon_code, $subtotal, $user->id);
                if ($couponResult['status'] === 'success') {
                    $discount = $couponResult['discount'];
                    $couponId = $couponResult['coupon_id'];
                }
            }

            // tax added 
            $taxAmount   = ($subtotal - $discount) * 0;
            $totalAmount = $subtotal - $discount + $taxAmount;

            $order = Order::create([
                'user_id'          => $user->id,
                'total_amount'     => $totalAmount,
                'status'           => 'pending',
                'payment_status'   => 'pending',
                'shipping_address' => json_encode($shippingAddress['data']),
                'payment_method'   => $request->payment_method,
            ]);

            foreach ($cartItems as $item) {
                $price = $item->variant
                    ? ($item->variant->discount_price ?: $item->variant->price)
                    : ($item->product->discount_price ?: $item->product->price);

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'qty'        => $item->qty,
                    'price'      => $price,
                ]);
            }

            if ($couponId) {
                CouponUsage::create([
                    'coupon_id' => $couponId,
                    'user_id'   => $user->id,
                    'order_id'  => $order->id,
                ]);
            }

            $razorpayOrderId = null;

            if ($request->payment_method === 'online') {
                $key    = env('RAZORPAY_KEY_ID');
                $secret = env('RAZORPAY_KEY_SECRET');

                if (empty($key) || empty($secret)) {
                    Log::error('Razorpay: Missing key/secret in config', [
                        'key'    => $key,
                        'secret' => $secret ? '***' : null,
                    ]);

                    DB::rollBack();

                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Payment configuration error. Contact support.',
                    ]);
                }

                try {
                    $api = new Api($key, $secret);

                    $razorpayOrder = $api->order->create([
                        'receipt'         => "rcpt_{$order->id}",
                        'amount'          => (int) round($totalAmount * 100), // paise
                        'currency'        => 'INR',
                        'payment_capture' => 1,
                    ]);

                    $razorpayOrderId = $razorpayOrder['id'] ?? null;

                    $order->update(['razorpay_order_id' => $razorpayOrderId]);
                } catch (\Throwable $e) {
                    Log::error('Razorpay order create failed', [
                        'message' => $e->getMessage(),
                        'trace'   => $e->getTraceAsString(),
                    ]);

                    DB::rollBack();

                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Payment gateway authentication failed. Check Razorpay keys.',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'            => 'success',
                'order_id'          => $order->id,
                'amount'            => $totalAmount,
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_key'      => env('RAZORPAY_KEY_ID'),
                'message'           => 'Order created successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('CreateOrder failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create order',
            ]);
        }
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'payment_method' => 'required|in:online,cod',
        ]);

        try {
            DB::beginTransaction();

            $order = Order::where('id', $request->order_id)
                ->where('payment_status', 'pending')
                ->first();

            if (!$order) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid order or order already processed'
                ]);
            }

            if ($request->payment_method === 'cod') {
                // COD flow
                $order->update([
                    'status' => 'confirmed',
                    'payment_status' => 'pending'
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'cod',
                    'amount' => $order->total_amount,
                    'status' => 'pending',
                ]);

                // Clear cart
                Cart::where('user_id', $order->user_id)->delete();

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Order confirmed! You can pay cash on delivery.',
                    'order_id' => $order->id,
                    'redirect' => route('order.success', $order->id)
                ]);
            } else {
                // Online payment verification
                $request->validate([
                    'razorpay_payment_id' => 'required',
                    'razorpay_signature' => 'required',
                ]);

                $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

                $attributes = [
                    'razorpay_order_id' => $order->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature
                ];

                $api->utility->verifyPaymentSignature($attributes);

                // Signature verified
                $order->update([
                    'status' => 'paid',
                    'payment_status' => 'paid'
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'razorpay',
                    'amount' => $order->total_amount,
                    'status' => 'success',
                    'transaction_id' => $request->razorpay_payment_id,
                ]);

                // Clear cart
                Cart::where('user_id', $order->user_id)->delete();

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Payment successful! Your order has been confirmed.',
                    'order_id' => $order->id,
                    'redirect' => route('order.success', $order->id)
                ]);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ]);
        }
    }

    private function getShippingAddress(Request $request, $userId)
    {
        if ($request->selected_address) {
            $address = CustomerAddress::where('id', $request->selected_address)
                ->where('user_id', $userId)
                ->first();

            if (!$address) {
                return ['status' => 'error', 'message' => 'Invalid address selected'];
            }

            return [
                'status' => 'success',
                'data' => [
                    'full_name' => $address->full_name,
                    'phone' => $address->phone,
                    'address_line1' => $address->address_line1,
                    'address_line2' => $address->address_line2,
                    'city' => $address->city,
                    'state' => $address->state,
                    'country' => $address->country,
                    'postal_code' => $address->postal_code
                ]
            ];
        }

        // Validate new address
        $request->validate([
            'full_name' => 'required',
            'phone' => 'required',
            'address_line1' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal_code' => 'required',
        ]);

        return [
            'status' => 'success',
            'data' => [
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city' => $request->city,
                'state' => $request->state,
                'country' => $request->country ?? 'India',
                'postal_code' => $request->postal_code
            ]
        ];
    }

    private function applyCouponInternal($couponCode, $subtotal, $userId)
    {
        $coupon = Coupon::where('code', $couponCode)
            ->where('status', 'active')
            ->where('valid_from', '<=', now())
            ->where('valid_to', '>=', now())
            ->where('min_order_value', '<=', $subtotal)
            ->first();

        if (!$coupon) {
            return ['status' => 'error'];
        }

        if ($coupon->discount_type === 'percentage') {
            $discount = ($subtotal * $coupon->amount) / 100;
            if ($coupon->max_discount && $discount > $coupon->max_discount) {
                $discount = $coupon->max_discount;
            }
        } else {
            $discount = $coupon->amount;
        }

        return [
            'status' => 'success',
            'discount' => min($discount, $subtotal),
            'coupon_id' => $coupon->id
        ];
    }
}
