<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\OrderTracking;
use Illuminate\Http\Request;

class OrderTrackingCustomerController extends Controller
{
    public function index()
    {
        return view('frontend.tracking.index');
    }

    // Handles POST, then redirects to URL with ID
    public function process(Request $request)
    {
        $request->validate([
            'trackid' => 'required|string',
        ]);

        $trackingId = $request->input('trackid');

        return redirect()->route('orderTracking.show', $trackingId);
    }

    // GET /order-tracking/{trackid}
    public function show(string $trackid)
    {
        $orderTracking = OrderTracking::where('tracking_id', $trackid)->first();

        if (! $orderTracking) {
            return redirect()
                ->route('orderTracking.index')
                ->withInput()
                ->with('error', 'No order found for this tracking ID.');
        }

        return view('frontend.tracking.details', [
            'orderTracking' => $orderTracking,
            'trackingId'    => $trackid,
        ]);
    }
}
