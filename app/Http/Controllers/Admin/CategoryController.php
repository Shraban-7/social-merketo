<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ContentCategory::get();

        return view('admin.content-categories', compact('categories'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data['is_active'] = true;

        $data['creator_id'] = auth()->user()->id;

        ContentCategory::create($data);

        return redirect()->back()->with('success', 'Content Category added successfully');
    }

    public function update(ContentCategory $category, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'is_active'=> 'required'
        ]);

        $data['updater_id'] = auth()->user()->id;

        $category->update($data);

        return redirect()->back()->with('success', 'Content Category Account updated successfully');
    }
}
