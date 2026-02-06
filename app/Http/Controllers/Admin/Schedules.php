<?php

namespace App\Http\Controllers\Admin;

use App\Schedule;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

const SCHE = 'pages/admin/schedules/';
class Schedules extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(SCHE.'index')->with('schedules', Schedule::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(SCHE.'create');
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
            'day_week' => 'required|max:255',
            'capacity' => 'required|numeric',
        ]);

        $s = new Schedule();
        $s->hour = $request->get('hour');
        $s->description = ($request->get('description')==null) ? 'No Description' : $request->get('description') ;
        $s->day_week = $request->get('day_week');
        $s->capacity = $request->get('capacity');
        $s->is_enabled = true;
        $s->save();

        Session::flash('alert-success', 'Schedule Created Successfully');
        return redirect()->route('schedules.index');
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
        $s = Schedule::find($id);
        if ($s==null) {
            Session::flash('alert-warning', 'Schedule ID not found');
            return redirect()->route('schedules.index');
        }
        return view(SCHE.'edit')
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
        $s = Schedule::find($id);
        if ($s==null) {
            Session::flash('alert-warning', 'Schedule ID not found');
            return redirect()->route('schedules.index');
        }
        $this->validate($request, [
            'description' => 'max:255',
            'hour' => 'required|max:255',
            'day_week' => 'required|max:255',
            'capacity' => 'required|numeric',
        ]);

        $s->hour = $request->get('hour');
        $s->description = ($request->get('description')==null) ? 'No Description' : $request->get('description') ;
        $s->day_week = $request->get('day_week');
        $s->capacity = $request->get('capacity');
        $s->is_enabled = true;
        $s->update();

        Session::flash('alert-success', 'Schedule Updated Successfully');
        return redirect()->route('schedules.edit', [$s->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $s = Schedule::find($id);
        if ($s == null) {
            Session::flash('alert-warning', 'Schedule ID not found');
            return redirect()->route('schedules.index');
        }

        if ($s->dropzones->count()>0) {
            Session::flash('alert-danger', 'Error. Schedule Associated to one or more dropzones');
            return redirect()->route('schedules.index');
        }
        $s->delete();
        Session::flash('alert-success', 'Schedule Deleted Successfully');
        return redirect()->route('schedules.index');
    }
}
