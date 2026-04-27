<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    public function index()
    {
        $places = Place::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.places.index', compact('places'));
    }

    public function create()
    {
        return view('admin.places.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['image_path'] = $this->handleImage($request);
        Place::create($data);
        return redirect()->route('admin.places.index')->with('status', 'Place added.');
    }

    public function edit(Place $place)
    {
        return view('admin.places.edit', compact('place'));
    }

    public function update(Request $request, Place $place)
    {
        $data = $this->validateData($request);

        if ($path = $this->handleImage($request)) {
            if ($place->image_path) {
                Storage::disk('public')->delete($place->image_path);
            }
            $data['image_path'] = $path;
        }

        $place->update($data);
        return redirect()->route('admin.places.index')->with('status', 'Place updated.');
    }

    public function destroy(Place $place)
    {
        if ($place->image_path) {
            Storage::disk('public')->delete($place->image_path);
        }
        $place->delete();
        return back()->with('status', 'Place removed.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }

    protected function handleImage(Request $request): ?string
    {
        if ($request->hasFile('image')) {
            return $request->file('image')->store('places', 'public');
        }
        return null;
    }
}
