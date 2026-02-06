<?php

namespace App\Http\Controllers\Admin;

use App\Jump;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

const JUMP = 'pages/admin/jumps/';

class Jumps extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(JUMP.'index')
            ->with('jumps', Jump::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(JUMP.'create');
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
            'description' => 'required|max:255',
            'type' => 'required|max:255',
            'altitude' => 'required|max:255',
            'desired_price' => 'required|numeric',
        ]);

        $jump = Jump::create($request->all());

        if ($jump==null) {
            Session::flash('alert-danger', 'Error: Could not Create Jump');
            return redirect()->route('jumps.create');
        }
        Session::flash('alert-success', 'Jump type Created Successfully');
        return redirect()->route('jumps.index');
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
        $j = Jump::find($id);
        if ($j==null) {
            Session::flash('alert-warning', 'Error: Jump Type Does Not Exist');
            return redirect()->route('jumps.index');
        }
        return view(JUMP.'edit')->with('jump', $j);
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
        $j = Jump::find($id);
        if ($j==null) {
            Session::flash('alert-warning', 'Error: Jump Type Does Not Exist');
            return redirect()->route('jumps.index');
        }

        $this->validate($request, [
            'description' => 'required|max:255',
            'type' => 'required|max:255',
            'altitude' => 'required|max:255',
            'desired_price' => 'required|numeric',
        ]);

        $j->description = $request->get('description');
        $j->type = $request->get('type');
        $j->altitude = $request->get('altitude');
        $j->desired_price = $request->get('desired_price');
        $j->update();

        Session::flash('alert-success', 'Jump type Updated Successfully');
        return redirect()->route('jumps.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $j = Jump::find($id);
        if ($j==null) {
            Session::flash('alert-warning', 'Error: Jump Type Does Not Exist');
            return redirect()->route('jumps.index');
        }
        $j->delete();
        Session::flash('alert-success', 'Jump type Deleted Successfully');
        return redirect()->route('jumps.index');
    }
}
