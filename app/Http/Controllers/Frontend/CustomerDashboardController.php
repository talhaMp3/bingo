<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class CustomerDashboardController extends Controller
{
    function OrderIndex()
    {
        $customer = auth('customer')->user();
        // dd($customer);   
        $orders = Order::where('user_id', $customer->id)->with('couponUsages.coupon', 'orderItems')->get();
        // dd($orders);
        return view('frontend.account.orders', compact('orders'));
    }
    function OrderShow($id)
    {
        $order = Order::with('customer.addresses', 'customer', 'orderItems', 'orderItems.variant', 'orderItems.product', 'payment', 'couponUsages', 'couponUsages.coupon')->findOrFail($id);
        return view('frontend.account.order-detail', compact('order'));
    }

    // function AddressesIndex() {
    //     $customer = auth('customer')->user();
    //     return view('frontend.account.addresses');
    // }
    public function index()
    {
        $customer = auth('customer')->user();

        $addresses = CustomerAddress::where('user_id', $customer->id)
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->get();

        $defaultAddress = $addresses->firstWhere('is_default', 1);

        return view('frontend.account.addresses', compact('addresses', 'defaultAddress'));
    }

    public function store(Request $request)
    {
        $customer = auth('customer')->user();

        $data = $request->validate([
            'full_name'     => 'required|string|max:100',
            'phone'         => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city'          => 'required|string|max:100',
            'state'         => 'required|string|max:100',
            'country'       => 'required|string|max:100',
            'postal_code'   => 'required|string|max:20',
            'is_default'    => 'nullable|boolean',
        ]);

        try {
            DB::transaction(function () use ($customer, $data) {
                $isDefault = !empty($data['is_default']);

                if ($isDefault) {
                    CustomerAddress::where('user_id', $customer->id)
                        ->update(['is_default' => 0]);
                }

                CustomerAddress::create([
                    'user_id'       => $customer->id,
                    'full_name'     => $data['full_name'],
                    'phone'         => $data['phone'],
                    'address_line1' => $data['address_line1'],
                    'address_line2' => $data['address_line2'] ?? null,
                    'city'          => $data['city'],
                    'state'         => $data['state'],
                    'country'       => $data['country'],
                    'postal_code'   => $data['postal_code'],
                    'is_default'    => $isDefault ? 1 : 0,
                ]);
            });

            return redirect()
                ->route('customer.addresses.index')
                ->with('success', 'Address added successfully!');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to add address. Please try again.')
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $customer = auth('customer')->user();

        $address = CustomerAddress::where('id', $id)
            ->where('user_id', $customer->id)
            ->first();

        if (!$address) {
            return redirect()
                ->back()
                ->with('error', 'Address not found.');
        }

        $data = $request->validate([
            'full_name'     => 'required|string|max:100',
            'phone'         => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city'          => 'required|string|max:100',
            'state'         => 'required|string|max:100',
            'country'       => 'required|string|max:100',
            'postal_code'   => 'required|string|max:20',
            'is_default'    => 'nullable|boolean',
        ]);

        try {
            DB::transaction(function () use ($customer, $address, $data) {
                $isDefault = !empty($data['is_default']);

                if ($isDefault) {
                    CustomerAddress::where('user_id', $customer->id)
                        ->where('id', '!=', $address->id)
                        ->update(['is_default' => 0]);
                }

                $address->update([
                    'full_name'     => $data['full_name'],
                    'phone'         => $data['phone'],
                    'address_line1' => $data['address_line1'],
                    'address_line2' => $data['address_line2'] ?? null,
                    'city'          => $data['city'],
                    'state'         => $data['state'],
                    'country'       => $data['country'],
                    'postal_code'   => $data['postal_code'],
                    'is_default'    => $isDefault ? 1 : 0,
                ]);
            });

            return redirect()
                ->route('customer.addresses.index')
                ->with('success', 'Address updated successfully!');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to update address. Please try again.')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $customer = auth('customer')->user();

        try {
            DB::transaction(function () use ($customer, $id) {
                $address = CustomerAddress::where('id', $id)
                    ->where('user_id', $customer->id)
                    ->first();

                if (!$address) {
                    throw new \RuntimeException('Address not found.');
                }

                $addressCount = CustomerAddress::where('user_id', $customer->id)->count();

                if ($addressCount <= 1) {
                    throw new \RuntimeException('You must have at least one address.');
                }

                $wasDefault = (bool) $address->is_default;

                $address->delete();

                if ($wasDefault) {
                    $firstAddress = CustomerAddress::where('user_id', $customer->id)->first();

                    if ($firstAddress) {
                        $firstAddress->update(['is_default' => 1]);
                    }
                }
            });

            return redirect()
                ->route('customer.addresses.index')
                ->with('success', 'Address deleted successfully!');
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function setDefault($id)
    {
        $customer = auth('customer')->user();

        try {
            DB::transaction(function () use ($customer, $id) {
                $address = CustomerAddress::where('id', $id)
                    ->where('user_id', $customer->id)
                    ->first();

                if (!$address) {
                    throw new \RuntimeException('Address not found.');
                }

                CustomerAddress::where('user_id', $customer->id)
                    ->update(['is_default' => 0]);

                $address->update(['is_default' => 1]);
            });

            return redirect()
                ->route('customer.addresses.index')
                ->with('success', 'Default address updated successfully!');
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to update default address. Please try again.');
        }
    }
}
