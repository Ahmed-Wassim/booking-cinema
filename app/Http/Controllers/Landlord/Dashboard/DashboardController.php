<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('landlord.dashboard.index');
    }
}
