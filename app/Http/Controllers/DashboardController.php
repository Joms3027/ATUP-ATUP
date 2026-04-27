<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bookings = $user->bookings()->latest()->take(5)->get();

        $stats = [
            'total' => $user->bookings()->count(),
            'pending' => $user->bookings()->where('status', 'pending')->count(),
            'approved' => $user->bookings()->where('status', 'approved')->count(),
            'completed' => $user->bookings()->where('status', 'completed')->count(),
        ];

        return view('dashboard', compact('bookings', 'stats'));
    }
}
