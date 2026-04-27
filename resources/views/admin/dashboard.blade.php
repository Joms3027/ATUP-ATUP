@extends('layouts.admin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ([
            ['label' => 'Total bookings', 'value' => $stats['total_bookings']],
            ['label' => 'Pending', 'value' => $stats['pending']],
            ['label' => 'Approved', 'value' => $stats['approved']],
            ['label' => 'Registered users', 'value' => $stats['users']],
            ['label' => "Today's visitors", 'value' => $stats['today_visitors']],
        ] as $c)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $c['label'] }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $c['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-900">Upcoming approved / pending hikes</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">All bookings &rarr;</a>
            </div>

            @if ($upcoming->isEmpty())
                <p class="mt-6 text-sm text-slate-500">No upcoming bookings.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($upcoming as $b)
                        <li class="flex items-center justify-between py-3">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $b->reference_no }} &middot; {{ $b->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $b->hike_date->format('F j, Y') }} &middot; {{ $b->visitors }} visitor(s)</p>
                            </div>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $b->statusBadgeClass() }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Next 7 days capacity</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($sevenDays as $d)
                    <li>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-700">{{ $d['label'] }}</span>
                            <span class="text-slate-500">
                                @if ($d['closed']) <span class="text-rose-600 font-semibold">Closed</span>
                                @else {{ $d['booked'] }} / {{ $d['limit'] }} @endif
                            </span>
                        </div>
                        <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            @php $pct = $d['limit'] > 0 ? min(100, round(($d['booked'] / max(1,$d['limit'])) * 100)) : 0; @endphp
                            <div class="h-full {{ $d['closed'] ? 'bg-rose-400' : ($d['remaining'] === 0 ? 'bg-rose-500' : ($d['remaining'] <= 5 ? 'bg-amber-500' : 'bg-brand-500')) }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Recent activity</h2>
        @if ($recent->isEmpty())
            <p class="mt-4 text-sm text-slate-500">No bookings yet.</p>
        @else
            <ul class="mt-4 divide-y divide-slate-100">
                @foreach ($recent as $b)
                    <li class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <a href="{{ route('admin.bookings.show', $b) }}" class="font-semibold text-slate-900 hover:underline">{{ $b->reference_no }}</a>
                            <span class="text-slate-500"> &middot; {{ $b->user->name }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-slate-500">
                            <span>{{ $b->hike_date->format('M j') }}</span>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 font-medium ring-1 ring-inset {{ $b->statusBadgeClass() }}">{{ ucfirst($b->status) }}</span>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
