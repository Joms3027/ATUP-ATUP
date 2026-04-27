@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('bookings.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to my bookings</a>

        <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Reference</p>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $booking->reference_no }}</h1>
                </div>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $booking->statusBadgeClass() }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hiking date</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">{{ $booking->hike_date->format('F j, Y (l)') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Visitors</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">{{ $booking->visitors }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</dt>
                    <dd class="mt-1 text-base text-slate-800">{{ $booking->contact_number ?: '—' }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Booked on</dt>
                    <dd class="mt-1 text-base text-slate-800">{{ $booking->created_at->format('M j, Y g:ia') }}</dd>
                </div>
            </dl>

            @if ($booking->notes)
                <div class="mt-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Notes</p>
                    <p class="mt-1 text-sm text-slate-700">{{ $booking->notes }}</p>
                </div>
            @endif

            @if ($booking->admin_remarks)
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Admin remarks</p>
                    <p class="mt-1 text-sm text-amber-900">{{ $booking->admin_remarks }}</p>
                </div>
            @endif

            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-800">Meeting point</p>
                <p class="mt-1">Sitio Manaile, Barangay Dumanguena, Municipality of Narra, Palawan.</p>
                <p class="mt-1 text-xs text-slate-500">Bring your reference number upon arrival. Kindly be on time.</p>
            </div>

            @if ($booking->status === 'pending')
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-6"
                    onsubmit="return confirm('Cancel this booking?');">
                    @csrf
                    <button class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                        Cancel booking
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
