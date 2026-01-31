<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('role_has_permissions')->delete();
        DB::table('permissions')->delete();
        DB::table('roles')->delete();

        foreach (AdminRole::cases() as $role) {
            Role::create([
                'title' =>  $role->title(),
                'name' =>  $role->value,
                'guard_name' =>  'web'
            ]);
        }

        $permissions = config('acl.permissions');
        
        foreach($permissions as $key => $permission) {
            Permission::create([
                'name' => $key,
                'title' => $permission['title'],
            ]);
            foreach($permission['roles'] as $role) {
                $roleCheck = Role::where('name', $role)->first();
                if($roleCheck) {
                    $roleCheck->givePermissionTo($key);
                }
            }
        }
    }
}