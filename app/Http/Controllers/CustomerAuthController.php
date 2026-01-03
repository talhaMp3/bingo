<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    protected function guard()
    {
        return Auth::guard('customer');
    }

    // LOGIN

    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Customer::where('email', $credentials['email'])->exists()) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->withInput($request->only('email'));
        }

        // optional: only active
        $credentials['status'] = 'active';

        $remember = $request->boolean('remember', false);

        if ($this->guard()->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $this->guard()->user()->update([
                'last_login' => now(),
                'login_type' => 'email',
            ]);

            return redirect()->intended(route('customer.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials or account inactive.'])
            ->withInput($request->only('email'));
    }

    // REGISTER

    public function showRegisterForm()
    {
        return view('frontend.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:100', 'unique:customers,email'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'password'  => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $customer = Customer::create([
            'full_name'      => $data['full_name'],
            'email'          => $data['email'],
            'phone'          => $data['phone'] ?? null,
            'password'       => Hash::make($data['password']),
            'status'         => 'active',
            'login_type'     => 'email',
            'email_verified' => 0,
        ]);

        $this->guard()->login($customer);

        return redirect()->route('customer.dashboard');
    }

    // DASHBOARD

    public function dashboard()
    {
        return view('frontend.account.dashboard');
    }

    // LOGOUT

    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
