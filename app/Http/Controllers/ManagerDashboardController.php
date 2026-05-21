<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('manager.dashboard', compact('user'));
    }
}
