<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingAvailability;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'total_bookings' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'users' => User::where('role', 'user')->count(),
            'today_visitors' => (int) Booking::whereDate('hike_date', $today)
                ->whereIn('status', ['pending', 'approved'])
                ->sum('visitors'),
        ];

        $upcoming = Booking::with('user')
            ->whereDate('hike_date', '>=', $today)
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('hike_date')
            ->take(8)
            ->get();

        $recent = Booking::with('user')->latest()->take(8)->get();

        $sevenDays = collect(range(0, 6))->map(function ($i) {
            $date = Carbon::today()->addDays($i);
            $snap = BookingAvailability::snapshot($date);
            return [
                'date' => $date,
                'label' => $date->format('D, M j'),
                ...$snap,
            ];
        });

        return view('admin.dashboard', compact('stats', 'upcoming', 'recent', 'sevenDays'));
    }
}
