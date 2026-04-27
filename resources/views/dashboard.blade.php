@extends('layouts.app')

@section('content')
    <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Hello, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">Here's a summary of your hiking permit activity.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-brand-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 5v14M5 12h14"/></svg>
            New booking
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Total bookings', 'value' => $stats['total'], 'tone' => 'bg-slate-50 text-slate-800'],
            ['label' => 'Pending', 'value' => $stats['pending'], 'tone' => 'bg-amber-50 text-amber-800'],
            ['label' => 'Approved', 'value' => $stats['approved'], 'tone' => 'bg-emerald-50 text-emerald-800'],
            ['label' => 'Completed', 'value' => $stats['completed'], 'tone' => 'bg-sky-50 text-sky-800'],
        ] as $card)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $card['label'] }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $card['value'] }}</p>
                <span class="mt-2 inline-block rounded-full px-2 py-0.5 text-[11px] font-medium {{ $card['tone'] }}">
                    {{ $card['label'] }}
                </span>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Recent bookings</h2>
            <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">View all &rarr;</a>
        </div>

        @if ($bookings->isEmpty())
            <div class="px-6 py-10 text-center text-sm text-slate-500">
                You haven't made any bookings yet.
                <a href="{{ route('bookings.create') }}" class="font-semibold text-brand-700 hover:underline">Book your first hike</a>.
            </div>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($bookings as $b)
                    <li class="flex items-center justify-between px-6 py-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-900">{{ $b->reference_no }}</span>
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $b->statusBadgeClass() }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </div>
                            <p class="mt-0.5 text-sm text-slate-500">
                                {{ $b->hike_date->format('F j, Y') }} &middot; {{ $b->visitors }} visitor(s)
                            </p>
                        </div>
                        <a href="{{ route('bookings.show', $b) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium hover:bg-slate-50">View</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
