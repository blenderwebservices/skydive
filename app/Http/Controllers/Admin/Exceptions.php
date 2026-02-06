<?php

namespace App\Http\Controllers\Admin;

use App\Exception;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Session\Session;

const EXCE = 'pages/admin/exceptions/';
class Exceptions extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(EXCE.'index')->with('schedules', Exception::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(EXCE.'create');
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
            'description' => 'max:255',
            'hour' => 'required|max:255',
            'date' => 'required|max:255',
            'capacity' => 'required|numeric',
        ]);

        $s = new Exception();
        $s->hour = $request->get('hour');
        $s->description = ($request->get('description')==null) ? 'No Description' : $request->get('description') ;
        $s->date = $request->get('date');
        $s->capacity = $request->get('capacity');
        $s->is_enabled = true;
        $s->save();

        Session::flash('alert-success', 'EXCEdule Created Successfully');
        return redirect()->route('EXCEdules.index');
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
        $s = Exception::find($id);
        if ($s==null) {
            Session::flash('alert-warning', 'Exception ID not found');
            return redirect()->route('exception.index');
        }
        return view(EXCE.'edit')
            ->with('s', $s);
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
        $s = Exception::find($id);
        if ($s==null) {
            Session::flash('alert-warning', 'Exception ID not found');
            return redirect()->route('exceptions.index');
        }
        $this->validate($request, [
            'description' => 'max:255',
            'hour' => 'required|max:255',
            'date' => 'required|max:255',
            'capacity' => 'required|numeric',
        ]);

        $s->hour = $request->get('hour');
        $s->description = ($request->get('description')==null) ? 'No Description' : $request->get('description') ;
        $s->date = $request->get('date');
        $s->capacity = $request->get('capacity');
        $s->is_enabled = true;
        $s->update();

        Session::flash('alert-success', 'Exception Updated Successfully');
        return redirect()->route('exceptions.edit', [$s->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $s = Exception::find($id);
        if ($s == null) {
            Session::flash('alert-warning', 'Exception ID not found');
            return redirect()->route('exceptions.index');
        }

        if ($s->dropzones->count()>0) {
            Session::flash('alert-danger', 'Error. Exception Associated to one or more dropzones');
            return redirect()->route('exceptions.index');
        }
        $s->delete();
        Session::flash('alert-success', 'Exception Deleted Successfully');
        return redirect()->route('exceptions.index');
    }
}
