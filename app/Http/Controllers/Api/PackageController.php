<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return response()->json($packages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'estimate' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $package = Package::create($request->all());

        return response()->json(['message' => 'Package created', 'package' => $package], 201);
    }

    public function show(Package $package)
    {
        return response()->json($package);
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'estimate' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $package->update($request->all());

        return response()->json(['message' => 'Package updated', 'package' => $package]);
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return response()->json(['message' => 'Package deleted']);
    }
}
