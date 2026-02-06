<?php

namespace App\Http\Controllers\Admin;

use App\Customer;
use Cartalyst\Sentinel\Roles\EloquentRole;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

const CUS = 'pages/admin/customers/';
class Customers extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cus = Customer::all();
        return view(CUS.'index')->with('cus', $cus);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        $cus = Customer::find($id);
        if ($cus==null) {
            Session::flash('alert-warning', 'Customer ID not found');
            return redirect()->route('customers.index');
        }
        return view(CUS.'edit')->with('cus', $cus);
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
        $cus = Customer::find($id);
        if ($cus==null) {
            Session::flash('alert-warning', 'Customer ID not found');
            return redirect()->route('customers.index');
        }

        $this->validate($request, [

            ]);


        $cus->first_name = $request->get('first_name');
        $cus->last_name = $request->get('last_name');
        $cus->identification = $request->get('identification');
        $cus->email = $request->get('email');
        $cus->phone = $request->get('phone');
        $cus->phone_work = $request->get('phone_work');
        $cus->phone_mobile = $request->get('phone_mobile');

        if ($request->get('user_id')==0) {
            $cus->user_id = null;
        } else {
            $cus->user_id = $request->get('user_id');
        }

        $cus->update();



        Session::flash('alert-success', 'Customer Edited Successfully');
        return redirect()->route('customers.edit', $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cus = Customer::find($id);
        if ($cus==null) {
            Session::flash('alert-warning', 'Customer ID not found');
            return redirect()->route('customers.index');
        }
        $cus->delete();

        Session::flash('alert-success', 'Customer Deleted Successfully');
        return redirect()->route('customers.index');
    }
}
