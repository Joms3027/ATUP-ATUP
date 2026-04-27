<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\DailyLimit;
use App\Models\Setting;
use Carbon\Carbon;

class BookingAvailability
{
    public static function defaultDailyLimit(): int
    {
        return (int) Setting::get('default_daily_limit', 30);
    }

    public static function maxVisitorsPerBooking(): int
    {
        return (int) Setting::get('max_visitors_per_booking', 10);
    }

    /**
     * Returns ['limit' => int, 'booked' => int, 'remaining' => int, 'closed' => bool, 'note' => ?string].
     */
    public static function snapshot(string|Carbon $date): array
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);
        $override = DailyLimit::whereDate('date', $date->toDateString())->first();

        $limit = $override?->max_visitors ?? static::defaultDailyLimit();
        $closed = (bool) ($override?->is_closed ?? false);

        $booked = (int) Booking::whereDate('hike_date', $date->toDateString())
            ->whereIn('status', ['pending', 'approved'])
            ->sum('visitors');

        $remaining = max(0, $limit - $booked);

        return [
            'limit' => $limit,
            'booked' => $booked,
            'remaining' => $remaining,
            'closed' => $closed,
            'note' => $override?->note,
        ];
    }
}
