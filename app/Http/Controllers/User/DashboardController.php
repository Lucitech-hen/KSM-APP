<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DashboardCard;
use App\Models\DashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin() && ! $request->session()->has('impersonator_id')) {
            return redirect()->route('admin.dashboard');
        }

        $card = $user->dashboardCards()->first() ?? new DashboardCard([
            'holder_name' => $user->name,
            'brand' => 'KSM Bank',
            'last_four' => '0000',
            'balance' => 0,
            'accent_color' => '#aef1d2',
            'status' => 'active',
        ]);

        $transactions = $user->dashboardTransactions()
            ->latest('transaction_date')
            ->latest()
            ->take(5)
            ->get();

        return view('users.dashboard', [
            'card' => $card,
            'chartPoints' => [22, 30, 28, 36, 44, 72, 78, 94, 66, 64, 52, 58, 86, 88, 100],
            'contacts' => $user->dashboardContacts()->latest()->take(5)->get(),
            'historyItems' => $transactions->take(3),
            'isImpersonating' => $request->session()->has('impersonator_id'),
            'services' => DashboardService::query()->where('is_active', true)->orderBy('name')->get(),
            'transactions' => $transactions,
        ]);
    }
}
