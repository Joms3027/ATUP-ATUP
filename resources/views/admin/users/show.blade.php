@extends('layouts.admin')
@section('page_title', $user->name)

@section('content')
    <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to users</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-100 text-lg font-bold text-brand-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div>
                    <h2 class="font-bold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="mt-5 space-y-3 text-sm">
                <div><dt class="text-slate-500 text-xs uppercase tracking-wider">Phone</dt><dd>{{ $user->phone ?: '—' }}</dd></div>
                <div><dt class="text-slate-500 text-xs uppercase tracking-wider">Address</dt><dd>{{ $user->address ?: '—' }}</dd></div>
                <div><dt class="text-slate-500 text-xs uppercase tracking-wider">Joined</dt><dd>{{ $user->created_at->format('F j, Y') }}</dd></div>
            </dl>

            <form method="POST" action="{{ route('admin.users.role', $user) }}" class="mt-6 space-y-3 border-t border-slate-100 pt-5">
                @csrf @method('PUT')
                <label class="block text-sm font-medium text-slate-700">Role</label>
                <select name="role" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="user" @selected($user->role === 'user')>User</option>
                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                </select>
                <button class="w-full rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Update role</button>
            </form>

            @if ($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-3"
                    onsubmit="return confirm('Delete this user and all their bookings?');">
                    @csrf @method('DELETE')
                    <button class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                        Delete user
                    </button>
                </form>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h3 class="text-base font-semibold text-slate-900">Booking history</h3>
            @if ($user->bookings->isEmpty())
                <p class="mt-4 text-sm text-slate-500">This user has no bookings yet.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($user->bookings as $b)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <div>
                                <a href="{{ route('admin.bookings.show', $b) }}" class="font-semibold text-slate-800 hover:underline">{{ $b->reference_no }}</a>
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
    </div>
@endsection
