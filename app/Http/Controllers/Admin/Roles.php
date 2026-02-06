<?php

namespace App\Http\Controllers\Admin;

use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Cartalyst\Sentinel\Roles\EloquentRole;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

const VIEW = 'pages/admin/roles/';

class Roles extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(VIEW.'index')
            ->with('roles', EloquentRole::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(VIEW.'create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:255|unique:roles',
            'slug' => 'required|max:255',
        ]);

        $role = Sentinel::getRoleRepository()->createModel()->create($request->all());

        if ($role==null) {
            Session::flash('alert-warning', 'Error: Could Not Create Role');
            return  redirect()->route('roles.create');
        }
        Session::flash('alert-success', 'Role Registered Successfully');
        return  redirect()->route('roles.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return 'Show';
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Sentinel::findRoleById($id);
        if ($role==null) {
            Session::flash('alert-warning', 'Error: Could Not Find Role');
            return redirect()->route('roles.index');
        }

        return view(VIEW.'edit')
            ->with('r', $role);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $role = Sentinel::findRoleById($id);
        if ($role==null) {
            Session::flash('alert-warning', 'Error: Could Not Find Role');
            return redirect()->route('roles.index');
        }

        $this->validate($request, [
            'name' => 'required|max:255',
            'slug' => 'required|max:255',
        ]);

        $role->name = $request->get('name');
        $role->slug = $request->get('slug');
        $role->update();

        Session::flash('alert-success', 'Role Updated Successfully');
        return  redirect()->route('roles.edit', ['roles'=>$id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return 'Destroy';
    }

    public function printList()
    {
        return 'Print List';
    }

    public function addPermission($id)
    {
        $role = Sentinel::findRoleById($id);
        if ($role==null) {
            Session::flash('alert-warning', 'Error: Role Not Found');
            return redirect()->route('roles.index');
        }
        return view(VIEW.'permission')->with('role', $role);
    }
    public function addPermissionDo(Request $request, $id)
    {
        $role = Sentinel::findRoleById($id);
        if ($role==null) {
            return redirect()->route('roles.index');
        }

        $role->addPermission($request->get('name'));
        $role->update();
        return redirect()->route('roles.addPermission', array('roles' => $id));
    }

    public function subPermission($id)
    {
        $role = Sentinel::findRoleById($id);
        return view(VIEW.'permissionSub')->with('role', $role);
    }
    public function subPermissionDo(Request $request, $id)
    {
        $role = Sentinel::findRoleById($id);
        if ($role==null) {
            return redirect()->route('roles.index');
        }

        $role->removePermission($request->get('permission'));

//        $arr = $role->permissions;
//        unset($arr[$request->get('name')]);
//
//        $role->permissions = $arr;
        $role->save();
        return redirect()->route('roles.subPermission', array('roles' => $id));
    }
}
