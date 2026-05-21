<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class GuestDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('guest.dashboard', compact('user'));
    }
}
