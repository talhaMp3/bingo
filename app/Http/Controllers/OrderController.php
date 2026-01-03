<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders_per_page = 10;

        // Build query with filters
        $query = Order::with(['customer', 'orderItems.product', 'orderItems.variant'])
            ->select('orders.*');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('orders.id', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('full_name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Payment status filter
        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // Get paginated results
        $orders = $query->orderBy('created_at', 'DESC')->paginate($orders_per_page);

        // Get statistics
        $total_orders = Order::count();
        $pending_orders = Order::where('status', 'pending')->count();
        $paid_orders = Order::where('payment_status', 'paid')->count();
        $delivered_orders = Order::where('status', 'delivered')->count();

        return view('admin.orders.index', compact(
            'orders',
            'total_orders',
            'pending_orders',
            'paid_orders',
            'delivered_orders'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,paid,shipped,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $old_status = $order->status;
        $order->status = $request->order_status;
        $order->save();

        // Log the activity
        // ActivityLog::create([
        //     'type' => 'order',
        //     'action' => 'update',
        //     'message' => "Order status updated from {$old_status} to {$request->order_status}",
        //     'reference_id' => $order->id,
        //     'user_type' => 'admin',
        //     'user_id' => auth()->id()
        // ]);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order status updated successfully!');
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed'
        ]);

        $order = Order::findOrFail($id);
        $old_status = $order->payment_status;
        $order->payment_status = $request->payment_status;
        $order->save();

        // Log the activity
        // ActivityLog::create([
        //     'type' => 'order',
        //     'action' => 'update',
        //     'message' => "Payment status updated from {$old_status} to {$request->payment_status}",
        //     'reference_id' => $order->id,
        //     'user_type' => 'admin',
        //     'user_id' => auth()->id()
        // ]);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Payment status updated successfully!');
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'orderItems.product', 'orderItems.variant', 'payment'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }
    // function invoice($id)
    // {
    //     dd($id);
    // }
}
