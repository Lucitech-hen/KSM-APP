<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DashboardTransaction;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admins.dashboard', [
            'adminCount' => User::query()->where('role', User::ROLE_ADMIN)->count(),
            'latestUsers' => User::query()->latest()->take(5)->get(),
            'totalTransactions' => DashboardTransaction::query()->count(),
            'userCount' => User::query()->where('role', User::ROLE_USER)->count(),
        ]);
    }
}
