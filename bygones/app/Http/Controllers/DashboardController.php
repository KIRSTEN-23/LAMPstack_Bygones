<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Administrator dashboard.
     */
    public function admin(): View
    {
        return view('dashboard.admin');
    }

    /**
     * Shared dashboard for:
     * - Lead
     * - Coach
     * - Colleague
     */
    public function facilitator(): View
    {
        return view('dashboard.facilitator');
    }

    /**
     * Apprentice dashboard.
     */
    public function apprentice(): View
    {
        return view('dashboard.apprentice');
    }
}