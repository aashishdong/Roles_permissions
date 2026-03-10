<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Session\Session;

class RolePermission extends Controller
{
    public function index() {
        $roles = Role::OrderBy('created_at', 'DESC')->paginate(10);
        return view('role.index',compact('roles'));
    }
    public function create() {
        return view('role.create');
    }
    public function store(Request $request) {
        $validator = Validator::make($request->all(),[
            'name' =>'required|unique:roles|min:3'
        ]);
        if($validator->passes()){
            Role::create(['name'=>$request->name]);
            return redirect(route('roles.index'))->with('success','Roles Created Successfully');
        }
        else{
            return redirect(route('roles.create'))->withInput()->withErrors($validator);
        }
    }
    public function edit($id) {
        $role = Role::findorfail($id);
        return view('role.edit',compact('role'));
    }
    public function update(Request $request, $id) {
        $role = Role::findorfail($id);
        $validator = Validator::make($request->all(),[
            'name' =>'required|min:3|unique:roles,name,'.$id.',id'
        ]);
        if($validator->passes()){
            $role->name = $request->name;
            $role->save();
            return redirect(route('roles.index'))->with('success','Roles Created Successfully');
        }
        else{
            return redirect(route('roles.edit',$id))->withInput()->withErrors($validator);
        }
    }
    public function destroy(Request $request){
        $id = $request->id;

        $role = Role::find($id);
        if($role==null){
            Session()->flash('error','Record Not Found');
            return response()->json([
                'status' => false
            ]);
        }
            $role->delete();
            Session()->flash('success','Successfully Deleted');
            return response()->json([
                'status' => true
            ]);
        }
    }

