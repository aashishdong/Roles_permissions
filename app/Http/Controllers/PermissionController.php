<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller implements HasMiddleware
{


    public static function middleware(): array
    {
        return [
            new Middleware('permission:View Permission', only: ['index']),
            new Middleware('permission:Create Permission', only: ['create']),
            new Middleware('permission:Edit Permission', only: ['edit']),
            new Middleware('permission:Delete Permission', only: ['delete']),

        ];
    }
    public function index()
    {
        $permissions = Permission::OrderBy('created_at', 'DESC')->paginate(10);
        return view('permission.list', compact('permissions'));
    }

    public function create()
    {
        return view('permission.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions|min:3'
        ]);
        if ($validator->passes()) {
            Permission::create(['name' => $request->name]);
            return redirect(route('permissions.index'))->with('success', 'created permission successfully');
        } else {
            return redirect(route('permissions.create'))->withInput()->withErrors($validator);
        }
    }
    public function edit($id)
    {
        $permission = Permission::findorfail($id);
        return view('permission.edit', compact('permission'));
    }


    public function update($id, Request $request)
    {

        $permission = Permission::findorfail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|unique:permissions,name,' . $id . ',id'
        ]);
        if ($validator->passes()) {
            $permission->name = $request->name;
            $permission->save();
            return redirect(route('permissions.index'))->with('success', 'permission Updated  successfully');
        } else {
            return redirect(route('permissions.edit', $id))->withInput()->withErrors($validator);
        }
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $permission = Permission::find($id);
        if ($permission == null) {
            Session()->flash('error', 'Record Not Found');
            return response()->json([
                'status' => false
            ]);
        }
        $permission->delete();

        Session()->flash('success', 'Permission Seccessfully deleted');
        return response()->json([
            'status' => true
        ]);
    }
}
