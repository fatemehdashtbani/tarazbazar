<?php

namespace App\Http\Controllers\Auth;

use App\Enums\StorePlan;
use App\Enums\StoreRole;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CustomerRegisterRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the seller registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Create the store and the seller account, then log the seller in.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request): User {
            $store = Store::create([
                'name' => $request->validated('store_name'),
                'plan' => StorePlan::Free,
                'status' => StoreStatus::Active,
            ]);

            $user = User::create([
                'name' => $request->validated('name'),
                'phone' => $request->validated('phone'),
                'email' => $request->validated('email'),
                'password' => $request->validated('password'),
                'role' => UserRole::Seller,
                'store_id' => $store->getKey(),
            ]);

            // The creator is the first owner of the store (ACL-005, UC-002).
            $store->memberships()->create([
                'user_id' => $user->getKey(),
                'role' => StoreRole::Owner,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('seller.dashboard')
            ->with('status', 'فروشگاه شما با موفقیت ایجاد شد.');
    }

    /**
     * Show the customer registration form.
     */
    public function createCustomer(): View
    {
        return view('auth.register-customer');
    }

    /**
     * Create the customer account and log them in.
     */
    public function storeCustomer(CustomerRegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
            'role' => UserRole::Customer,
            'store_id' => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->intended(route('storefront'))
            ->with('status', 'حساب خریدار شما با موفقیت ایجاد شد.');
    }
}
