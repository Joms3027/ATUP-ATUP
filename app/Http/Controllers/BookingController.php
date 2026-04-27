<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->orderByDesc('hike_date')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $maxPerBooking = BookingAvailability::maxVisitorsPerBooking();
        return view('bookings.create', compact('maxPerBooking'));
    }

    public function availability(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date'],
        ]);

        $date = Carbon::parse($request->query('date'));
        $snapshot = BookingAvailability::snapshot($date);

        return response()->json([
            'date' => $date->toDateString(),
            'formatted_date' => $date->format('F j, Y'),
            'is_past' => $date->isPast() && !$date->isToday(),
            ...$snapshot,
        ]);
    }

    public function store(Request $request)
    {
        $maxPerBooking = BookingAvailability::maxVisitorsPerBooking();

        $data = $request->validate([
            'hike_date' => ['required', 'date', 'after_or_equal:today'],
            'visitors' => ['required', 'integer', 'min:1', "max:$maxPerBooking"],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $date = Carbon::parse($data['hike_date']);
        $snapshot = BookingAvailability::snapshot($date);

        if ($snapshot['closed']) {
            return back()
                ->withInput()
                ->withErrors(['hike_date' => 'Booking is closed for this date. Please choose another day.']);
        }

        if ($data['visitors'] > $snapshot['remaining']) {
            return back()
                ->withInput()
                ->withErrors([
                    'visitors' => "Only {$snapshot['remaining']} slot(s) remain for " . $date->format('F j, Y') . '.',
                ]);
        }

        $booking = Booking::create([
            'reference_no' => 'ATU-' . strtoupper(Str::random(8)),
            'user_id' => Auth::id(),
            'hike_date' => $date->toDateString(),
            'visitors' => $data['visitors'],
            'contact_number' => $data['contact_number'] ?? Auth::user()->phone,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('status', 'Booking submitted! Reference: ' . $booking->reference_no);
    }

    public function show(Booking $booking)
    {
        $this->authorizeBooking($booking);
        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->status !== 'pending') {
            return back()->withErrors(['booking' => 'Only pending bookings can be cancelled.']);
        }

        $booking->update(['status' => 'cancelled']);
        return back()->with('status', 'Booking cancelled successfully.');
    }

    protected function authorizeBooking(Booking $booking): void
    {
        if ($booking->user_id !== Auth::id() && ! Auth::user()?->isAdmin()) {
            abort(403);
        }
    }
}
