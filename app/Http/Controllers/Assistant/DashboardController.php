<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Toon de beveiligde assistentomgeving.
     */
    public function index(Request $request): View
    {
        return view('assistant.dashboard', [
            'user' => $request->user(),
        ]);
    }
}
