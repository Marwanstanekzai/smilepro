<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Toon het afzonderlijke admin-dashboard voor praktijkmanagement.
     */
    public function index(Request $request): View
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderBy('id')
            ->get();

        return view('admin.dashboard', [
            'user' => $request->user(),
            'totalUsers' => User::query()->count(),
            'activeUsers' => User::query()->where('is_active', true)->count(),
            'roles' => $roles,
        ]);
    }
}
