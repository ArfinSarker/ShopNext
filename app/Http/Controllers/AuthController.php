<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $previousSessionId = $request->session()->getId();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:customer,seller',
            'password' => 'required|string|min:6|confirmed',
        ];

        if ($request->role === 'seller') {
            $rules['store_name'] = 'required|string|max:255';
            $rules['store_phone'] = 'nullable|string|max:20';
            $rules['store_address'] = 'nullable|string|max:500';
            $rules['store_description'] = 'nullable|string|max:1000';
        }

        $validated = $request->validate($rules);

        $isSeller = $request->role === 'seller';
        $storeSlug = null;
        if ($isSeller && !empty($request->store_name)) {
            $baseSlug = Str::slug($request->store_name);
            $storeSlug = $baseSlug;
            $count = 1;
            while (User::where('store_slug', $storeSlug)->exists()) {
                $storeSlug = "{$baseSlug}-{$count}";
                $count++;
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'status' => $isSeller ? 'pending' : 'active',
            'is_approved' => $isSeller ? false : true,
            'store_name' => $isSeller ? $request->store_name : null,
            'store_slug' => $storeSlug,
            'store_description' => $isSeller ? $request->store_description : null,
            'store_phone' => $isSeller ? ($request->store_phone ?? $validated['phone']) : null,
            'store_address' => $isSeller ? $request->store_address : null,
            'commission_rate' => 5.00,
            'password' => Hash::make($validated['password']),
        ]);

        if ($isSeller) {
            return redirect()->route('login')->with('info', 'Your seller account has been registered and is pending approval from the Main Admin. You will be able to manage your store once approved.');
        }

        Auth::login($user);

        // Migrate guest cart items to the newly registered customer
        CartService::migrateGuestCart($user, $previousSessionId);
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user->role)->with('success', 'Welcome to ShopNext! Your customer account has been created successfully.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $previousSessionId = $request->session()->getId();

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $inputEmail = strtolower(trim($credentials['email']));

        // Resolve demo seller alias: map demo auto-fill seller@shopnext.com to active verified seller
        if ($inputEmail === 'seller@shopnext.com' && !User::where('email', 'seller@shopnext.com')->exists()) {
            $credentials['email'] = 'apex.tech@shopnext.com';
        }

        if (Auth::attempt($credentials, $request->remember)) {
            $user = Auth::user();

            if ($user->status === 'suspended') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been suspended by the platform administrator.']);
            }

            if ($user->isSeller() && (!$user->is_approved || $user->status === 'pending')) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your seller account is awaiting approval from the Main Admin.']);
            }

            if ($user->status === 'rejected') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your seller registration was rejected by the administrator.']);
            }

            // Migrate guest cart items to the authenticated user before session regeneration
            CartService::migrateGuestCart($user, $previousSessionId);

            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user->role);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }

    private function redirectBasedOnRole($role)
    {
        if ($role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($role === 'seller') {
            return redirect()->intended('/seller/dashboard');
        } else {
            return redirect()->intended('/customer/dashboard');
        }
    }
}
