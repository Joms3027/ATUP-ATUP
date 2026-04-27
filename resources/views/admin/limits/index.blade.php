@extends('layouts.admin')
@section('page_title', 'Daily Limits')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900">Global defaults</h3>
            <p class="mt-1 text-sm text-slate-500">Applied to all days unless overridden below.</p>

            <form method="POST" action="{{ route('admin.limits.defaults') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Default daily visitor limit</label>
                    <input type="number" name="default_daily_limit" min="1" max="1000" value="{{ $default }}"
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Max visitors per booking</label>
                    <input type="number" name="max_visitors_per_booking" min="1" max="100" value="{{ $maxPerBooking }}"
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <button class="w-full rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Save defaults</button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h3 class="text-base font-semibold text-slate-900">Set a per-day override</h3>
            <p class="mt-1 text-sm text-slate-500">Adjust the cap for a specific day, or close the day entirely.</p>

            <form method="POST" action="{{ route('admin.limits.store') }}" class="mt-5 grid gap-4 sm:grid-cols-4">
                @csrf
                <div class="sm:col-span-1">
                    <label class="block text-sm font-medium text-slate-700">Date</label>
                    <input type="date" name="date" required value="{{ now()->toDateString() }}"
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Max visitors</label>
                    <input type="number" name="max_visitors" min="0" max="1000" required value="{{ $default }}"
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div class="flex items-end">
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_closed" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        Closed
                    </label>
                </div>
                <div class="sm:col-span-4">
                    <label class="block text-sm font-medium text-slate-700">Note (optional)</label>
                    <input type="text" name="note" maxlength="255"
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500"
                        placeholder="e.g. Holiday, maintenance day">
                </div>
                <div class="sm:col-span-4">
                    <button class="rounded-xl bg-brand-600 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-700">Save override</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900">Next 30 days</h3>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            @foreach ($calendar as $d)
                <div class="rounded-xl border border-slate-200 p-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $d['label'] }}</p>
                    <p class="mt-1 text-sm">
                        @if ($d['closed'])
                            <span class="font-semibold text-rose-600">Closed</span>
                        @else
                            <span class="font-semibold text-slate-900">{{ $d['booked'] }} / {{ $d['limit'] }}</span>
                            <span class="text-slate-500"> &middot; {{ $d['remaining'] }} left</span>
                        @endif
                    </p>
                    @if ($d['limit'] !== $d['default'] && ! $d['closed'])
                        <p class="mt-1 text-[11px] text-amber-700">Override active</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900">Active overrides</h3>
        @if ($limits->isEmpty())
            <p class="mt-3 text-sm text-slate-500">No overrides yet.</p>
        @else
            <table class="mt-4 min-w-full divide-y divide-slate-100 text-sm">
                <thead class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr><th class="py-2">Date</th><th>Max</th><th>Status</th><th>Note</th><th></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($limits as $l)
                        <tr>
                            <td class="py-2 font-medium">{{ $l->date->format('F j, Y') }}</td>
                            <td>{{ $l->max_visitors }}</td>
                            <td>{{ $l->is_closed ? 'Closed' : 'Open' }}</td>
                            <td>{{ $l->note ?: '—' }}</td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.limits.destroy', $l) }}" onsubmit="return confirm('Remove override?')">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-600 hover:underline">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
