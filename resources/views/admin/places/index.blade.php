@extends('layouts.admin')
@section('page_title', 'Places to visit')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-500">These are shown on the public landing page.</p>
        <a href="{{ route('admin.places.create') }}" class="rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Add place</a>
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($places as $place)
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="aspect-[4/3] bg-slate-100">
                    @if ($place->image_path)
                        <img src="{{ asset('storage/' . $place->image_path) }}" alt="{{ $place->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-slate-400">No image</div>
                    @endif
                </div>
                <div class="p-4">
                    <div class="flex items-start justify-between">
                        <h3 class="font-semibold text-slate-900">{{ $place->title }}</h3>
                        <span class="text-[11px] {{ $place->is_active ? 'text-emerald-700' : 'text-slate-500' }}">
                            {{ $place->is_active ? 'Visible' : 'Hidden' }}
                        </span>
                    </div>
                    <p class="mt-1 line-clamp-3 text-sm text-slate-600">{{ $place->description }}</p>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('admin.places.edit', $place) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium hover:bg-slate-50">Edit</a>
                        <form method="POST" action="{{ route('admin.places.destroy', $place) }}" onsubmit="return confirm('Delete this place?');">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-sm font-medium text-rose-700 hover:bg-rose-100">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                No places yet. <a href="{{ route('admin.places.create') }}" class="font-semibold text-brand-700 hover:underline">Add the first one</a>.
            </div>
        @endforelse
    </div>
@endsection
