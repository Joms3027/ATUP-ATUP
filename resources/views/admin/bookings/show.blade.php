@extends('layouts.admin')
@section('page_title', 'Booking ' . $booking->reference_no)

@section('content')
    <a href="{{ route('admin.bookings.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to bookings</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $booking->reference_no }}</h2>
                    <p class="text-sm text-slate-500">Submitted {{ $booking->created_at->format('M j, Y g:ia') }}</p>
                </div>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $booking->statusBadgeClass() }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hiking date</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $booking->hike_date->format('F j, Y (l)') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Visitors</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $booking->visitors }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</dt>
                    <dd class="mt-1 text-slate-800">{{ $booking->contact_number ?: '—' }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Booked by</dt>
                    <dd class="mt-1 text-slate-800">{{ $booking->user->name }} &middot; {{ $booking->user->email }}</dd>
                </div>
            </dl>

            @if ($booking->notes)
                <div class="mt-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">User notes</p>
                    <p class="mt-1 text-sm text-slate-700">{{ $booking->notes }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900">Update booking</h3>
            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-4 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $s)
                            <option value="{{ $s }}" @selected($booking->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Admin remarks</label>
                    <textarea name="admin_remarks" rows="4"
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">{{ old('admin_remarks', $booking->admin_remarks) }}</textarea>
                </div>
                <button class="w-full rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Save changes</button>
            </form>

            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" class="mt-4"
                onsubmit="return confirm('Delete this booking permanently?');">
                @csrf @method('DELETE')
                <button class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                    Delete booking
                </button>
            </form>
        </div>
    </div>
@endsection
