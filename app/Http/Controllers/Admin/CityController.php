<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::orderBy('order')->get();
        return view('admin.cities.index', compact('cities'));
    }

    public function create()
    {
        return view('admin.cities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'office_type' => 'required',
            'events_completed' => 'required|numeric',
            'features' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|numeric',
            'is_active' => 'boolean',
        ]);

        // Process features
        if ($request->features) {
            $features = array_filter(explode("\n", $request->features));
            $validated['features'] = array_map('trim', $features);
        }

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cities', 'public');
        }

        City::create($validated);
        return redirect()->route('admin.cities.index')->with('success', 'City added successfully.');
    }

    public function edit(City $city)
    {
        return view('admin.cities.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'office_type' => 'required',
            'events_completed' => 'required|numeric',
            'features' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|numeric',
            'is_active' => 'boolean',
        ]);

        // Process features
        if ($request->features) {
            $features = array_filter(explode("\n", $request->features));
            $validated['features'] = array_map('trim', $features);
        }

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($city->image) {
                Storage::disk('public')->delete($city->image);
            }
            $validated['image'] = $request->file('image')->store('cities', 'public');
        }

        $city->update($validated);
        return redirect()->route('admin.cities.index')->with('success', 'City updated successfully.');
    }

    public function destroy(City $city)
    {
        if ($city->image) {
            Storage::disk('public')->delete($city->image);
        }
        $city->delete();
        return redirect()->route('admin.cities.index')->with('success', 'City deleted successfully.');
    }
}
