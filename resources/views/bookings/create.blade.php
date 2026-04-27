@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to dashboard</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Book a hiking permit</h1>
            <p class="mt-1 text-sm text-slate-500">Pick a date and we'll check real-time availability for you.</p>
        </div>

        <form method="POST" action="{{ route('bookings.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700">Hiking date</label>
                <input type="date" id="hike_date" name="hike_date" required
                    min="{{ now()->toDateString() }}"
                    value="{{ old('hike_date', now()->addDay()->toDateString()) }}"
                    class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div id="availability" class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                Checking availability&hellip;
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Number of visitors</label>
                <input type="number" name="visitors" min="1" max="{{ $maxPerBooking }}" required
                    value="{{ old('visitors', 1) }}"
                    class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <p class="mt-1 text-xs text-slate-500">Up to {{ $maxPerBooking }} visitors per booking.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Contact number</label>
                <input type="text" name="contact_number" value="{{ old('contact_number', auth()->user()->phone) }}"
                    class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Notes <span class="text-slate-400">(optional)</span></label>
                <textarea name="notes" rows="3"
                    class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    placeholder="Any special requests or additional information">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium hover:bg-slate-50">Cancel</a>
                <button class="rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-brand-700">
                    Submit booking
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        const dateInput = document.getElementById('hike_date');
        const availabilityBox = document.getElementById('availability');

        async function loadAvailability() {
            const date = dateInput.value;
            if (!date) return;
            availabilityBox.innerHTML = '<span class="text-slate-500">Checking availability&hellip;</span>';
            try {
                const res = await fetch(`{{ route('bookings.availability') }}?date=${date}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                renderAvailability(data);
            } catch (e) {
                availabilityBox.innerHTML = '<span class="text-rose-600">Unable to load availability.</span>';
            }
        }

        function renderAvailability(d) {
            if (d.is_past) {
                availabilityBox.className = 'rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700';
                availabilityBox.innerHTML = `<strong>${d.formatted_date}</strong> is in the past. Please choose a future date.`;
                return;
            }
            if (d.closed) {
                availabilityBox.className = 'rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700';
                availabilityBox.innerHTML = `<strong>${d.formatted_date}</strong> is closed for bookings.${d.note ? ' &mdash; ' + d.note : ''}`;
                return;
            }
            const pct = d.limit > 0 ? Math.min(100, Math.round((d.booked / d.limit) * 100)) : 0;
            const tone = d.remaining === 0 ? 'rose' : d.remaining <= 5 ? 'amber' : 'emerald';
            availabilityBox.className = `rounded-xl border border-${tone}-200 bg-${tone}-50 p-4 text-sm text-${tone}-800`;
            availabilityBox.innerHTML = `
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold">${d.formatted_date}</p>
                        <p class="mt-0.5">${d.remaining} of ${d.limit} slots remaining (${d.booked} booked)</p>
                    </div>
                    <span class="text-2xl font-bold">${d.remaining}</span>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-white/70">
                    <div class="h-full bg-${tone}-500" style="width:${pct}%"></div>
                </div>
                ${d.note ? `<p class="mt-2 text-xs">${d.note}</p>` : ''}
            `;
        }

        dateInput.addEventListener('change', loadAvailability);
        loadAvailability();
    </script>
    @endpush
@endsection
