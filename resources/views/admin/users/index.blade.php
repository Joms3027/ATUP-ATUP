@extends('layouts.admin')
@section('page_title', 'Users')

@section('content')
    <form class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm grid gap-3 md:grid-cols-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or email"
            class="rounded-xl border-slate-300 text-sm md:col-span-2 focus:border-brand-500 focus:ring-brand-500">
        <select name="role" class="rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="">All roles</option>
            <option value="user" @selected(request('role') === 'user')>User</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
        </select>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Bookings</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $u->phone ?: '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset
                                {{ $u->role === 'admin' ? 'bg-indigo-50 text-indigo-700 ring-indigo-200' : 'bg-slate-50 text-slate-700 ring-slate-200' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $u->bookings_count }}</td>
                        <td class="px-4 py-3">{{ $u->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.users.show', $u) }}" class="font-semibold text-brand-700 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
