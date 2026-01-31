<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        // return $request->all();
        $data = $request->validate([
            'features.*' => 'required|string|max:255',
            'name' => 'required|string',
            'price' => 'nullable|numeric',
            'duration' => 'nullable|numeric',
            'target_views' => 'required|numeric',
            'publishers_visible' => 'required|boolean',
        ]);

        $data['features'] = json_encode($request->input('features'));
        $data['slug'] = str_slug($request->name);

        Package::create($data);

        return redirect()->route('admin.packages.index')->with('success','Package added successfully');

    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Package $package, Request $request)
    {
        $data = $request->validate([
            'features.*' => 'required|string|max:255',
            'name' => 'required|string',
            'price' => 'nullable|numeric',
            'duration' => 'nullable|numeric',
            'is_active' => 'required',
            'target_views' => 'required|numeric',
            'publishers_visible' => 'required|boolean',
        ]);

        $data['features'] = json_encode($request->input('features'));
        $data['slug'] = str_slug($request->name);

        $package->update($data);

        return redirect()->route('admin.packages.index')->with('success','Package updated successfully');
    }

}
