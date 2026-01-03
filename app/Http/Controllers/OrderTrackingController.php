<?php

namespace App\Http\Controllers;

use App\Models\OrderTracking;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index()
    {
        $trackings = OrderTracking::latest()->paginate(20);

        return view('admin.order-tracking.index', compact('trackings'));
    }

    public function create()
    {
        $tracking = null;

        return view('admin.order-tracking.create', compact('tracking'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $total   = (float) ($data['total_amount'] ?? 0);
        $advance = (float) ($data['advance_amount'] ?? 0);
        $data['remaining_amount']  = $total - $advance;
        $data['status']            = $data['status'] ?? 'Shipping';
        $data['shipping_included'] = $data['shipping_included'] ?? 'Yes';

        OrderTracking::create($data);

        return redirect()
            ->route('admin.order-tracking.index')
            ->with('success', 'Tracking record added successfully.');
    }

    public function edit(OrderTracking $orderTracking)
    {
        $tracking = $orderTracking;

        return view('admin.order-tracking.create', compact('tracking'));
    }

    public function update(Request $request, OrderTracking $orderTracking)
    {
        $data = $this->validatedData($request, true);

        $total   = (float) ($data['total_amount'] ?? 0);
        $advance = (float) ($data['advance_amount'] ?? 0);
        $data['remaining_amount']  = $total - $advance;
        $data['status']            = $data['status'] ?? $orderTracking->status ?? 'Shipping';
        $data['shipping_included'] = $data['shipping_included'] ?? $orderTracking->shipping_included ?? 'Yes';

        $orderTracking->update($data);

        return redirect()
            ->route('admin.order-tracking.index')
            ->with('success', 'Tracking record updated successfully.');
    }

    protected function validatedData(Request $request, bool $isUpdate = false): array
    {
        return $request->validate([
            'order_id'          => ['required', 'string', 'max:100'],
            'tracking_id'       => ['required', 'string', 'max:100'],
            'customer_name'     => ['required', 'string', 'max:255'],
            'contact'           => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $digits = preg_replace('/\D+/', '', $value);
                    if ($digits !== '' && (strlen($digits) < 10 || strlen($digits) > 15)) {
                        $fail('Contact number must be between 10-15 digits.');
                    }
                },
            ],
            'product_name'      => ['nullable', 'string', 'max:255'],

            'total_amount'      => ['nullable', 'numeric', 'min:0'],
            'advance_amount'    => ['nullable', 'numeric', 'min:0', 'lte:total_amount'],

            'transport_detail'  => ['nullable', 'string'],
            'from_location'     => ['nullable', 'string', 'max:255'],
            'to_location'       => ['nullable', 'string', 'max:255'],

            'dispatch_date'     => ['nullable', 'date'],
            'expected_delivery' => ['nullable', 'date', 'after_or_equal:dispatch_date'],

            'status'            => ['nullable', 'in:Order Placed,Shipping,OnTheWay,Near By City,Deliver'],
            'shipping_included' => ['nullable', 'in:Yes,No'],
        ], [
            'order_id.required'      => 'Order ID is required.',
            'tracking_id.required'   => 'Tracking ID is required.',
            'customer_name.required' => 'Customer name is required.',
            'advance_amount.lte'     => 'Advance amount cannot be greater than total amount.',
            'expected_delivery.after_or_equal' => 'Expected delivery date must be after dispatch date.',
        ]);
    }
    public function destroy($id)
    {
        $tracking = OrderTracking::findOrFail($id);
        $tracking->delete();

        // If you later call via AJAX, you can switch on request()->ajax()
        return redirect()
            ->route('admin.order-tracking.index')
            ->with('success', 'Tracking record deleted successfully.');
    }
}
