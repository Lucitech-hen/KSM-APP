<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserImpersonationController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 422, 'Admins can only impersonate standard user accounts.');

        $admin = $request->user();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('impersonator_id', $admin->id);
        $request->session()->put('impersonator_name', $admin->name);

        return redirect()
            ->route('dashboard')
            ->with('status', 'You are now impersonating '.$user->name.'.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $adminId = $request->session()->pull('impersonator_id');

        abort_unless($adminId, 403);

        $request->session()->forget('impersonator_name');

        Auth::login(User::query()->findOrFail($adminId));
        $request->session()->regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'You are back in your admin account.');
    }
}
