<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user(); // or Auth::guard('customer')->user();

        if (! $user) {
            return redirect()->route('login');
        }

        return view('frontend.account.details', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user(); // or Auth::guard('customer')->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $table = $user->getTable();

        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => [
                'email',
                'max:255',
                Rule::unique($table, 'email')->ignore($user->id),
            ],
            'phone'  => ['nullable', 'regex:/^[\+]?[0-9\s\-\(\)]{10,}$/'],
            'gender' => ['nullable', 'in:male,female,other'],
        ];

        // Password rules
        if ($user->login_type === 'google' && is_null($user->password)) {
            // Google user with no password set yet – allow setting password without current_password
            if ($request->filled('new_password') || $request->filled('confirm_password')) {
                $rules['new_password'] = ['required', 'string', 'min:6', 'confirmed'];
            }
        } else {
            // Email user (or google with existing password) – require current_password if changing password
            if (
                $request->filled('current_password') ||
                $request->filled('new_password') ||
                $request->filled('confirm_password')
            ) {
                $rules['current_password'] = ['required'];
                $rules['new_password']     = ['required', 'string', 'min:6', 'confirmed'];
            }
        }

        $validated = $request->validate($rules);

        $updatePassword = false;

        if (isset($rules['new_password']) && $request->filled('new_password')) {
            // If user has an existing password, verify current password
            if (!($user->login_type === 'google' && is_null($user->password))) {
                if (! Hash::check($request->current_password, $user->password)) {
                    return back()
                        ->withErrors(['current_password' => 'Current password is incorrect'])
                        ->withInput();
                }
            }

            $updatePassword = true;
        }

        // Update basic fields
        $user->full_name = $validated['full_name'];

        // Only allow changing email for email-type accounts
        if ($user->login_type === 'email') {
            $user->email = $validated['email'];
        }

        $user->phone  = $validated['phone'] ?? null;
        $user->gender = $validated['gender'] ?? null;

        if ($updatePassword) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        // Update session display name/email if you use them
        session([
            'user_name'  => $user->full_name,
            'user_email' => $user->email,
        ]);

        return back()->with('success', 'Account details updated successfully!');
    }
}
