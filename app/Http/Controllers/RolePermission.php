<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RolePermission extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware('permission:View Role', only: ['index']),
            new Middleware('permission:Create Role', only: ['create']),
            new Middleware('permission:Edit Role', only: ['edit']),
            new Middleware('permission:Delete Role', only: ['delete']),

        ];
    }

    public function index()
    {
        $roles = Role::OrderBy('created_at', 'ASC')->paginate(10);
        return view('role.index', compact('roles'));
    }
    public function create()
    {
        $permissions = Permission::OrderBy('created_at', 'ASC')->paginate(20);
        return view('role.create', compact('permissions'));
    }
    public function edit($id)
    {
        $role = Role::findorfail($id);
        $haspermission = $role->permissions->pluck('name');
        $permissions = Permission::OrderBy('created_at', 'ASC')->paginate(20);

        return view('role.edit', compact('role', 'haspermission', 'permissions'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles|min:3'
        ]);
        if ($validator->passes()) {
            $role = Role::create(['name' => $request->name]);
            if (!empty($request->permission)) {
                foreach ($request->permission as $name) {
                    $role->givePermissionTo($name);
                }
            }

            return redirect(route('roles.index'))->with('success', 'Roles Created Successfully');
        } else {
            return redirect(route('roles.create'))->withInput()->withErrors($validator);
        }
    }
    public function update(Request $request, $id)
    {
        $role = Role::findorfail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|unique:roles,name,' . $id . ',id'
        ]);
        if ($validator->passes()) {
            $role->name = $request->name;
            $role->save();
            if (!empty($request->permission)) {
                $role->syncPermissions($request->permission);
            } else {
                $role->syncPermissions([]);
            }

            return redirect(route('roles.index'))->with('success', 'Roles Updated Successfully');
        } else {
            return redirect(route('roles.edit', $id))->withInput()->withErrors($validator);
        }
    }
    public function destroy(Request $request)
    {
        $id = $request->id;

        $role = Role::find($id);
        if ($role == null) {
            Session()->flash('error', 'Record Not Found');
            return response()->json([
                'status' => false
            ]);
        }
        $role->delete();
        Session()->flash('success', 'Successfully Deleted');
        return response()->json([
            'status' => true
        ]);
    }
}
