<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Enums\AccountType;
use App\Enums\IntendedType;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterCustomerRequest;
use App\Http\Requests\RegisterVendorRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the customer registration form.
     */
    public function createCustomer(): View
    {
        return view('auth.register-customer');
    }

    /**
     * Create a new marketplace account with the default client path.
     */
    public function storeCustomer(RegisterCustomerRequest $request): RedirectResponse
    {
        return $this->register($request, IntendedType::Client);
    }

    /**
     * Show the vendor registration form or route an existing user to onboarding.
     */
    public function createVendor(Request $request): View|RedirectResponse
    {
        if ($request->user() !== null) {
            if ($request->user()->isStaff()) {
                abort(403);
            }

            return redirect('/vendor/onboarding/business');
        }

        return view('auth.register-vendor');
    }

    /**
     * Create a new marketplace account with the vendor path.
     */
    public function storeVendor(RegisterVendorRequest $request): RedirectResponse
    {
        return $this->register($request, IntendedType::Vendor);
    }

    /**
     * Persist and sign in a newly registered marketplace account.
     */
    private function register(RegisterCustomerRequest $request, IntendedType $intendedType): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'account_type' => AccountType::Marketplace,
            'intended_type' => $intendedType,
            'status' => AccountStatus::Active,
        ]);

        event(new Registered($user));

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()->route('verification.notice');
    }
}
