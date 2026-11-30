<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Toon het afzonderlijke admin-dashboard met actuele statistieken uit de database.
     */
    public function index(Request $request): View
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderBy('id')
            ->get();

        $totalUsers = User::query()->count();
        $activeUsers = User::query()->where('is_active', true)->count();
        $usersWithoutRole = User::query()->whereNull('role_id')->count();

        $totalAppointments = Appointment::query()->count();
        $confirmedAppointments = Appointment::query()
            ->where('status', Appointment::STATUS_CONFIRMED)
            ->count();
        $bookableSlotsCount = Availability::query()->bookable()->count();

        return view('admin.dashboard', [
            'user' => $request->user(),
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'usersWithoutRole' => $usersWithoutRole,
            'roles' => $roles,
            'totalAppointments' => $totalAppointments,
            'confirmedAppointments' => $confirmedAppointments,
            'bookableSlotsCount' => $bookableSlotsCount,
        ]);
    }
}
