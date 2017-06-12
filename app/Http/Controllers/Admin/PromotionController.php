<?php

namespace App\Http\Controllers\Admin;

use App\Promotion;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

const VIEW = 'pages/admin/promotions/';

class PromotionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(VIEW.'index')->with('promos',Promotion::all());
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
            'code' => 'required|max:255|unique:promotions',
            'dropzone_id' => 'required',
            'min_pax' => 'required|numeric',
            'max_pax' => 'required|numeric',
            'is_active_from' => 'required|date',
            'is_active_to' => 'required|date',
            'template_mail' => 'required',
            'template_invite' => 'required',
        ]);

        $promo = Promotion::create($request->all());

        if($promo==null){
            Session::flash('alert-warning', 'Error: Could Not Create Role');
            return  redirect()->route('admin.roles.create');
        }
        Session::flash('alert-success', 'Role Registered Successfully');
        return  redirect()->route('admin.roles.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Promotion::find($id);
        if($role==null){
            Session::flash('alert-warning', 'Error: Could Not Find Promotion');
            return redirect()->route('admin.promotions.index');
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
        $pro = Promotion::find($id);
        if($pro==null){
            Session::flash('alert-warning', 'Error: Could Not Find Promotion');
            return redirect()->route('admin.promotions.index');
        }

        $this->validate($request, [
            'dropzone_id' => 'required',
            'min_pax' => 'required|numeric',
            'max_pax' => 'required|numeric',
            'is_active_from' => 'required|date',
            'is_active_to' => 'required|date',
            'template_mail' => 'required',
            'template_invite' => 'required',
        ]);

        $pro->dropzone_id = $request->get('dropzone_id');
        $pro->min_pax = $request->get('min_pax');
        $pro->max_pax = $request->get('max_pax');
        $pro->is_active_from = $request->get('is_active_from');
        $pro->is_active_to = $request->get('is_active_to');
        $pro->template_mail = $request->get('template_mail');
        $pro->template_invite = $request->get('template_invite');
        $pro->update();

        Session::flash('alert-success', 'Role Updated Successfully');
        return  redirect()->route('admin.promotions.edit',[$id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function activate (Request $request, $id){
        $pro = Promotion::find($id);
        if($pro==null){
            Session::flash('alert-warning', 'Error: Could Not Find Promotion');
            return redirect()->route('admin.promotions.index');
        }
        $pro->is_active = true;
        $pro->update();
        return redirect()->route('admin.promotions.index');
    }
    public function deactivate (Request $request, $id){
        $pro = Promotion::find($id);
        if($pro==null){
            Session::flash('alert-warning', 'Error: Could Not Find Promotion');
            return redirect()->route('admin.promotions.index');
        }
        $pro->is_active = false;
        $pro->update();
        return redirect()->route('admin.promotions.index');
    }
}
