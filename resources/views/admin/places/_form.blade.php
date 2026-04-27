<div class="mx-auto max-w-2xl">
    <a href="{{ route('admin.places.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to places</a>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
        @csrf
        @if ($method !== 'POST') @method($method) @endif

        <div>
            <label class="block text-sm font-medium text-slate-700">Title</label>
            <input type="text" name="title" required value="{{ old('title', $place?->title) }}"
                class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Description</label>
            <textarea name="description" rows="4" required
                class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">{{ old('description', $place?->description) }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700">Sort order</label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $place?->sort_order ?? 0) }}"
                    class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                        @checked(old('is_active', $place?->is_active ?? true))
                        class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Visible on public page
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Image (optional)</label>
            @if ($place?->image_path)
                <img src="{{ asset('storage/' . $place->image_path) }}" class="mt-2 h-32 w-32 rounded-lg object-cover">
            @endif
            <input type="file" name="image" accept="image/*"
                class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG or WebP up to 4 MB.</p>
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.places.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium hover:bg-slate-50">Cancel</a>
            <button class="rounded-xl bg-brand-600 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                {{ $place ? 'Update place' : 'Create place' }}
            </button>
        </div>
    </form>
</div>
