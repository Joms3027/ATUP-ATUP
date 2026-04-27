@extends('layouts.app')

@section('content')
    <div class="flex items-end justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">My bookings</h1>
            <p class="mt-1 text-sm text-slate-500">All hiking permit bookings you've made.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-brand-700">
            New booking
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($bookings->isEmpty())
            <div class="px-6 py-12 text-center text-sm text-slate-500">
                No bookings yet.
            </div>
        @else
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Reference</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Visitors</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($bookings as $b)
                        <tr>
                            <td class="px-6 py-3 font-semibold text-slate-800">{{ $b->reference_no }}</td>
                            <td class="px-6 py-3">{{ $b->hike_date->format('M j, Y') }}</td>
                            <td class="px-6 py-3">{{ $b->visitors }}</td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $b->statusBadgeClass() }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('bookings.show', $b) }}" class="font-semibold text-brand-700 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
