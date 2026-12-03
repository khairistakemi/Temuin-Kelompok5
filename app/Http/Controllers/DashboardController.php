<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard layout view.
     */
    public function index(): View
    {
        return view('dashboard');
    }
}
