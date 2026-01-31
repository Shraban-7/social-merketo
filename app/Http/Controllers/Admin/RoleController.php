<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        });
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:roles,title',
        ]);

        $name = strtolower(str_replace(' ', '_', $request->title));

        $role = Role::create([
            'title' => $request->title,
            'name' => $name,
            'guard_name' => 'web'
        ]);

        // $permissions = Permission::whereIn('id', $request->permissions)->pluck('id')->toArray();
        // $role->syncPermissions($permissions);

        return redirect()->route('admin.roles.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|unique:roles,title,' . $id,
            'permissions' => 'required|array'
        ]);

        $role = Role::findOrFail($id);

        $name = strtolower(str_replace(' ', '_', $request->title));
        $role->title = $request->title;
        $role->name = $name;
        $role->save();

        $permissions = Permission::whereIn('id', $request->permissions)->pluck('id')->toArray();
        $role->syncPermissions($permissions);

        return response()->json([
            'success' => true,
            'message' => 'Role and permissions updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        // Ensure you can't delete the 'admin' role
        if ($role->name === 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete the admin role.'
            ]);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Role deleted successfully.'
        ]);
    }
}
