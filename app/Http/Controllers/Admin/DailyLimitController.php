<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyLimit;
use App\Models\Setting;
use App\Services\BookingAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DailyLimitController extends Controller
{
    public function index()
    {
        $default = BookingAvailability::defaultDailyLimit();
        $maxPerBooking = BookingAvailability::maxVisitorsPerBooking();

        $limits = DailyLimit::orderBy('date')
            ->whereDate('date', '>=', Carbon::today()->subDays(7))
            ->get();

        $calendar = collect(range(0, 29))->map(function ($i) use ($default) {
            $date = Carbon::today()->addDays($i);
            $snap = BookingAvailability::snapshot($date);
            return [
                'date' => $date,
                'label' => $date->format('D, M j'),
                'default' => $default,
                ...$snap,
            ];
        });

        return view('admin.limits.index', compact('limits', 'default', 'maxPerBooking', 'calendar'));
    }

    public function storeDefault(Request $request)
    {
        $data = $request->validate([
            'default_daily_limit' => ['required', 'integer', 'min:1', 'max:1000'],
            'max_visitors_per_booking' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        Setting::set('default_daily_limit', $data['default_daily_limit']);
        Setting::set('max_visitors_per_booking', $data['max_visitors_per_booking']);

        return back()->with('status', 'Default limits updated.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'max_visitors' => ['required', 'integer', 'min:0', 'max:1000'],
            'is_closed' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DailyLimit::updateOrCreate(
            ['date' => $data['date']],
            [
                'max_visitors' => $data['max_visitors'],
                'is_closed' => (bool) ($data['is_closed'] ?? false),
                'note' => $data['note'] ?? null,
            ]
        );

        return back()->with('status', 'Daily limit saved for ' . Carbon::parse($data['date'])->format('F j, Y') . '.');
    }

    public function destroy(DailyLimit $limit)
    {
        $limit->delete();
        return back()->with('status', 'Override removed.');
    }
}
