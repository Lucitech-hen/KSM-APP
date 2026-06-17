<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admins.users.index', [
            'users' => User::query()
                ->where('role', User::ROLE_USER)
                ->latest()
                ->paginate(10),
        ]);
    }
}
