<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::ordered()->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'is_popular' => 'boolean',
            'order' => 'nullable|integer',
        ]);

        // Convert features from textarea to array
        if (!empty($validated['features'])) {
            $features = array_filter(array_map('trim', explode("\n", $validated['features'])));
            $validated['features'] = $features;
        }

        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_active'] = true;

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully!');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'is_popular' => 'boolean',
            'order' => 'nullable|integer',
        ]);

        // Convert features from textarea to array
        if (!empty($validated['features'])) {
            $features = array_filter(array_map('trim', explode("\n", $validated['features'])));
            $validated['features'] = $features;
        } else {
            $validated['features'] = [];
        }

        $validated['is_popular'] = $request->has('is_popular');

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully!');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully!');
    }

    public function toggleStatus(Package $package)
    {
        $package->update(['is_active' => !$package->is_active]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package status updated!');
    }
}
