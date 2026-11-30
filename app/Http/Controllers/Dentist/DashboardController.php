<?php

namespace App\Http\Controllers\Dentist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Toon de beveiligde tandartsomgeving.
     */
    public function index(Request $request): View
    {
        return view('dentist.dashboard', [
            'user' => $request->user(),
        ]);
    }
}
