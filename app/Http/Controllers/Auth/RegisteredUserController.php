<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin,vendor,logistics_partner,finance_team'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'business_registration' => ['nullable', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'business_name' => $request->business_name,
            'business_registration' => $request->business_registration,
            'tax_id' => $request->tax_id,
            'status' => true, // Active by default
        ]);

        // Create role-specific records
        $this->createRoleSpecificRecord($user);

        event(new Registered($user));

        Auth::login($user);

        // Redirect to role-specific dashboard
        return redirect()->route($user->getDashboardRoute());
    }

    /**
     * Create role-specific records for the user
     */
    private function createRoleSpecificRecord(User $user): void
    {
        switch ($user->role) {
            case User::ROLE_VENDOR:
                // Create vendor record
                $user->vendor()->create([
                    'business_name' => $user->business_name,
                    'business_registration' => $user->business_registration,
                    'tax_id' => $user->tax_id,
                    'commission_rate' => config('app.default_commission_rate', 0.05),
                    'status' => 'pending_approval',
                ]);
                break;

            case User::ROLE_LOGISTICS:
                // Create logistics partner record
                $user->logisticsPartner()->create([
                    'company_name' => $user->business_name,
                    'service_areas' => json_encode([]), // Empty array initially
                    'vehicle_types' => json_encode([]), // Empty array initially
                    'status' => 'pending_approval',
                ]);
                break;

            case User::ROLE_FINANCE:
                // Create finance team member record
                $user->financeTeamMember()->create([
                    'department' => 'Finance',
                    'access_level' => 'standard',
                    'status' => 'pending_approval',
                ]);
                break;

            case User::ROLE_ADMIN:
                // Admin users don't need additional records
                break;
        }
    }
}
