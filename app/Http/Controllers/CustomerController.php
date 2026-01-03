<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount(['orders as total_orders'])
            ->withSum(
                ['orders as total_spent' => function ($q) {
                    $q->where('payment_status', 'paid');
                }],
                'total_amount' // column to sum from orders table
            )
            ->withMax('orders', 'created_at');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Login type filter
        if ($request->has('login_type') && $request->login_type !== 'all') {
            $query->where('login_type', $request->login_type);
        }

        $total_customers    = Customer::count();
        $active_customers   = Customer::where('status', 'active')->count();
        $google_customers   = Customer::where('login_type', 'google')->count();
        $verified_customers = Customer::where('email_verified', true)->count();

        $customers = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.customer.index', compact(
            'customers',
            'total_customers',
            'active_customers',
            'google_customers',
            'verified_customers'
        ));
    }


    // public function updateStatus(Request $request, $id)
    // {
    //     $request->validate([
    //         'status' => 'required|in:active,inactive,banned'
    //     ]);

    //     $customer = Customer::findOrFail($id);
    //     $oldStatus = $customer->status;
    //     $customer->update(['status' => $request->status]);

    //     // Log activity
    //     // activity()
    //     //     ->performedOn($customer)
    //     //     ->causedBy(auth()->user())
    //     //     ->log("Customer status updated from {$oldStatus} to {$request->status}");

    //     return redirect()->back()->with('success', 'Customer status updated successfully!');
    // }

    public function banCustomer(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['status' => 'banned']);

        // Log activity
        // activity()
        //     ->performedOn($customer)
        //     ->causedBy(auth()->user())
        //     ->log('Customer banned');

        return redirect()->back()->with('success', 'Customer has been banned successfully!');
    }

    // public function show($id)
    // {
    //     $customer = Customer::with(['orders' => function ($query) {
    //         $query->orderBy('created_at', 'desc');
    //     }])->findOrFail($id);

    //     return view('admin.customers.show', compact('customer'));
    // }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        // Get customer addresses
        $addresses = CustomerAddress::where('user_id', $id)
            ->orderBy('is_default', 'desc')
            ->get();

        // Get orders summary
        $orders_summary = Order::where('user_id', $id)
            ->selectRaw('
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered_orders,
                SUM(CASE WHEN payment_status = "paid" THEN total_amount ELSE 0 END) as total_spent,
                MAX(created_at) as last_order_date
            ')
            ->first();

        // Get recent orders (last 5)
        $recent_orders = Order::where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get wishlist count
        $wishlist_count = Wishlist::where('user_id', $id)->count();

        return view('admin.customer.show', compact(
            'customer',
            'addresses',
            'orders_summary',
            'recent_orders',
            'wishlist_count'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,banned'
        ]);

        $customer = Customer::findOrFail($id);
        $oldStatus = $customer->status;
        $customer->update(['status' => $request->status]);

        // Log activity
        // ActivityLog::create([
        //     'type' => 'customer',
        //     'action' => 'update',
        //     'message' => "Customer status updated to {$request->status}",
        //     'reference_id' => $customer->id,
        //     'user_type' => 'admin',
        //     'user_id' => auth()->id()
        // ]);

        return redirect()->route('admin.customers.show', $id)
            ->with('success', 'Customer status updated successfully!');
    }

    public function export(Request $request)
    {
        // Implement export logic here
        // You can use Laravel Excel package or simple CSV export
        return response()->json(['message' => 'Export functionality to be implemented']);
    }
}
