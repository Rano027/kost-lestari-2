<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class TenantDashboardController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = auth()->user();

        $tenant = $user->tenant()
            ->with([
                'room',
                'booking',
                'payments',
            ])
            ->first();

        return view('tenant.dashboard', compact('user', 'tenant'));
    }
}