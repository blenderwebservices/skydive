<?php

namespace App\Http\Controllers\Admin;

use App\AppConfig;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

const APP_CONFIG = 'pages/admin/appConfig/';

class AppConfigs extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(APP_CONFIG.'index')
            ->with('configs', AppConfig::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(APP_CONFIG.'create');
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
            'name' => 'required|max:255',
            'options' => 'required'
        ]);

        $appConfig = AppConfig::create($request->all());

        if ($appConfig==null) {
            Session::flash('alert-danger', 'Error: Could not Create Jump');
            return redirect()->route('app-config.create');
        }
        Session::flash('alert-success', 'AppConfig type Created Successfully');
        return redirect()->route('app-config.index');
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
        $config = AppConfig::find($id);
        if ($config==null) {
            Session::flash('alert-warning', 'Error: AppConfig Type Does Not Exist');
            return redirect()->route('app-config.index');
        }
        return view(APP_CONFIG.'edit')->with('config', $config);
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
        $j = AppConfig::find($id);
        if ($j==null) {
            Session::flash('alert-warning', 'Error: AppConfig Type Does Not Exist');
            return redirect()->route('app-config.index');
        }

        $this->validate($request, [
            'options' => 'required',
            'status' => 'required'
        ]);

        $j->options = $request->get('options');
        $j->status = $request->get('status');
        $j->update();

        Session::flash('alert-success', 'AppConfig type Updated Successfully');
        return redirect()->route('app-config.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $j = AppConfig::find($id);
        if ($j==null) {
            Session::flash('alert-warning', 'Error: AppConfig Type Does Not Exist');
            return redirect()->route('app-config.index');
        }
        $j->delete();
        Session::flash('alert-success', 'AppConfig type Deleted Successfully');
        return redirect()->route('app-config.index');
    }
}
