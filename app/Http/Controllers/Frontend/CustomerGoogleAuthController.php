<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Google\Client as GoogleClient;
use Exception;

class CustomerGoogleAuthController extends Controller
{
    public function handleGoogleLogin(Request $request)
    {
        // Check if Google credential exists
        if (!$request->has('credential') || empty($request->credential)) {
            Log::error('Google Login: Credential missing in POST');
            return redirect()->route('customer.login')
                ->with('error', 'No credential received. Please try logging in again.');
        }

        $client = new GoogleClient([
            'client_id' => env('GOOGLE_CLIENT_ID')
        ]);

        $id_token = $request->credential;

        try {
            $payload = $client->verifyIdToken($id_token);

            if (!$payload) {
                Log::error('Google Login: ID Token verification failed');
                return redirect()->route('customer.login')
                    ->with('error', 'Invalid ID token. Please try logging in again.');
            }

            $email = $payload['email'];
            $name = $payload['name'];
            $google_id = $payload['sub'];
            $picture = $payload['picture'] ?? null;

            // Email validation
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Log::error("Google Login: Invalid email format: $email");
                return redirect()->route('customer.login')
                    ->with('error', 'Invalid email format.');
            }

            // Check if user exists
            $customer = Customer::where('email', $email)->first();

            if ($customer) {
                // Status check
                if ($customer->status !== 'active') {
                    Log::warning("Google Login: Blocked inactive user: $email");
                    return redirect()->route('customer.login')
                        ->with('error', 'Your account is inactive. Please contact support.');
                }

                // Update existing customer
                $customer->update([
                    'google_id' => $google_id,
                    'login_type' => 'google',
                    'profile_image' => $picture ?: $customer->profile_image,
                    'last_login' => now(),
                ]);

                Log::info("Google Login: Existing customer logged in: $email");
            } else {
                // Create new customer
                $customer = Customer::create([
                    'full_name' => $name,
                    'email' => $email,
                    'google_id' => $google_id,
                    'login_type' => 'google',
                    'profile_image' => $picture,
                    'email_verified' => true,
                    'status' => 'active',
                    'last_login' => now(),
                ]);

                Log::info("Google Login: New customer created: $email");
            }

            // Handle Remember Me
            if ($request->has('remember_me') && $request->remember_me === 'on') {
                $token = bin2hex(random_bytes(16));
                $expire_time = now()->addDays(7);

                $customer->update([
                    'remember_token' => $token,
                    'remember_expires' => $expire_time,
                ]);

                cookie()->queue(
                    'remember_token',
                    $token,
                    7 * 24 * 60, // 7 days in minutes
                    '/',
                    null,
                    true, // secure (only HTTPS)
                    true, // httpOnly
                    false,
                    'Lax' // sameSite
                );
            }

            // Login the customer
            Auth::guard('customer')->login($customer, true);

            // Handle redirect
            $redirectUrl = session('redirect_after_login', route('home'));
            session()->forget('redirect_after_login');

            return redirect($redirectUrl)
                ->with('success', 'Logged in successfully with Google!');
        } catch (Exception $e) {
            Log::error('Google Login Exception: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return redirect()->route('customer.login')
                ->with('error', 'Error verifying Google login. Please try again.');
        }
    }
}
