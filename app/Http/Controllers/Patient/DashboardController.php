<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Toon het aparte patiëntdashboard.
     */
    public function index(Request $request): View
    {
        return view('patient.dashboard', [
            'user' => $request->user(),
        ]);
    }
}
