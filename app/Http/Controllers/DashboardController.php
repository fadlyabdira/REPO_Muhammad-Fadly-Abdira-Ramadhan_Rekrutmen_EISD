<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function customer()
    {
        return view('dashboard.customer');
    }

    public function provider()
    {
        return view('dashboard.provider');
    }

    public function admin()
    {
        return view('dashboard.admin');
    }
}