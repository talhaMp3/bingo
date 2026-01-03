<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class CustomerSocialAuthController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirect();
    }

    /**
     * Handle Google OAuth Callback
     */
    public function handleGoogleCallback()
    {
        try {
            // Get user from Google
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Find or create customer
            $customer = Customer::updateOrCreate(
                ['email' => $googleUser->email],
                [
                    'full_name'      => $googleUser->name,
                    'google_id'      => $googleUser->id,
                    'login_type'     => 'google',
                    'email_verified' => true,
                    'status'         => 'active',
                    'password'       => Hash::make(uniqid()), // Random password
                    'last_login'     => now(),
                ]
            );

            // Check if banned
            if ($customer->status === 'banned') {
                return redirect()->route('customer.login')
                    ->with('error', 'Your account has been banned.');
            }

            // Login customer
            Auth::guard('customer')->login($customer, true);

            return redirect()->route('customer.dashboard')
                ->with('success', 'Welcome back, ' . $customer->full_name . '!');
        } catch (Exception $e) {
            return redirect()->route('customer.login')
                ->with('error', 'Google login failed. Please try again.');
        }
    }
}
