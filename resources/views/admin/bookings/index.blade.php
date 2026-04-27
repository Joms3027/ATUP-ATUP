@extends('layouts.admin')
@section('page_title', 'Bookings')

@section('content')
    <form class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm grid gap-3 md:grid-cols-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search reference, name, email"
            class="rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
        <input type="date" name="date" value="{{ request('date') }}"
            class="rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
        <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="">All statuses</option>
            @foreach (['pending', 'approved', 'rejected', 'cancelled', 'completed'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button class="flex-1 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Visitors</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $b->reference_no }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-800">{{ $b->user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $b->user->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $b->hike_date->format('M j, Y') }}</td>
                        <td class="px-4 py-3">{{ $b->visitors }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $b->statusBadgeClass() }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="font-semibold text-brand-700 hover:underline">Open</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">No bookings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
