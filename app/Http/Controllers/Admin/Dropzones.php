<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Dropzone;
use App\Jump;
use App\Multimedia;
use App\Offer;
use App\Schedule;
use App\AppConfig;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

const DZ = 'pages/admin/dropzones/';

class Dropzones extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(DZ.'index')
            ->with('dz', Dropzone::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(DZ.'create');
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
            'name' => 'required|max:255|unique:dropzone',
            'description' => 'required|max:255',
        ]);

        $dz = Dropzone::create($request->all());
        if ($dz==null) {
            Session::flash('alert-warning', 'Error: Could Not Register Dropzone');
            return redirect()->route('dropzones.index');
        }
        Session::flash('alert-success', 'Dropzone Registered Successfully');
        return redirect()->route('dropzones.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $dz = Dropzone::find($id);
        $jumps = Jump::all();
        $schedules = Schedule::orderBy('day_week', 'ASC')->orderBy('hour', 'ASC')->get();
        $offers = Offer::all();
        $multimedia = Multimedia::all();
        $configs = AppConfig::all();

        return view(DZ.'show')
            ->with('dz', $dz)
            ->with('jumps', $jumps)
            ->with('offers', $offers)
            ->with('schedules', $schedules)
            ->with('multimedia', $multimedia)
            ->with('configs', $configs);
    }

    public function attachProperty(Request $request, $id)
    {
        $dz = Dropzone::find($id);
        if ($dz==null) {
            Session::flash('alert-success', 'Error, Dropzone not Found');
            return redirect()->route('dropzones.index');
        }

        if ($request->get('config')!=null) {
            $appConfig = AppConfig::find($request->get('config'));
            if ($appConfig != null) {
                Session::flash('alert-success', 'App Config Successfully Attached');
                $dz->appConfigs()->attach($appConfig);
            }
        }

        if ($request->get('jump')!=null) {
            $jump = Jump::find($request->get('jump'));
            if ($jump != null) {
                Session::flash('alert-success', 'Jump Successfully Attached');
                $dz->jumps()->attach($jump);
            }
        }

        if ($request->get('offer')!=null) {
            $offer = Offer::find($request->get('offer'));
            if ($offer != null) {
                Session::flash('alert-success', 'Offer Successfully Attached');
                $dz->offers()->attach($offer);
            }
        }

        if ($request->get('multimedia')!=null) {
            $multimedia = Multimedia::find($request->get('multimedia'));
            if ($multimedia!=null) {
                Session::flash('alert-success', 'Multimedia Successfully Attached');
                $dz->multimedia()->attach($multimedia);
            }
        }

        if ($request->get('schedule')!=null) {
            $schedule = Schedule::find($request->get('schedule'));
            if ($schedule!=null) {
                Session::flash('alert-success', 'Schedule Successfully Attached');
                $dz->schedules()->attach($schedule);
            }
        }
        return redirect()->route('dropzones.show', [$id]);
    }

    public function detachProperty(Request $request, $id)
    {
        $dz = Dropzone::find($id);
        if ($dz==null) {
            Session::flash('alert-success', 'Error, Dropzone not Found');
            return redirect()->route('dropzones.index');
        }

        if ($request->get('config')!=null) {
            $appConfig = AppConfig::find($request->get('config'));
            if ($appConfig != null) {
                Session::flash('alert-success', 'App Config Successfully Detached');
                $dz->appConfigs()->detach($appConfig);
            }
        }

        if ($request->get('jump')!=null) {
            $jump = Jump::find($request->get('jump'));
            if ($jump != null) {
                Session::flash('alert-success', 'Jump Successfully Detached');
                $dz->jumps()->detach($jump);
            }
        }

        if ($request->get('offer')!=null) {
            $offer = Offer::find($request->get('offer'));
            if ($offer != null) {
                Session::flash('alert-success', 'Offer Successfully Detached');
                $dz->offers()->detach($offer);
            }
        }

        if ($request->get('multimedia')!=null) {
            $multimedia = Multimedia::find($request->get('multimedia'));
            if ($multimedia!=null) {
                Session::flash('alert-success', 'Multimedia Successfully Detached');
                $dz->multimedia()->detach($multimedia);
            }
        }

        if ($request->get('schedule')!=null) {
            $schedule = Schedule::find($request->get('schedule'));
            if ($schedule!=null) {
                Session::flash('alert-success', 'Schedule Successfully Detached');
                $dz->schedules()->detach($schedule);
            }
        }
        return redirect()->route('dropzones.show', [$id]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $dz = Dropzone::find($id);
        if ($dz == null) {
            Log::info('edit NULL ID:'.$id);
            Session::flash('alert-warning', 'Error: Dropzone Not Found');
            return redirect()->route('dropzones.index');
        }
        Log::info('edit ID:'.$id);
        return view(DZ.'edit')
            ->with('dz', $dz);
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
        $dz = Dropzone::find($id);
        if ($dz == null) {
            Session::flash('alert-warning', 'Error: Dropzone Not Found');
            return redirect()->route('dropzones.index');
        }

        $this->validate($request, [
            'name' => 'required|max:255',
            'description' => 'required|max:255',
        ]);

        $dz->name = $request->get('name');
        $dz->description = $request->get('description');
        $dz->update();

        Session::flash('alert-success', 'Updated Successfully');
        return redirect()->route('dropzones.edit', [$id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $dz = Dropzone::find($id);
        if ($dz == null) {
            Session::flash('alert-warning', 'Error: Dropzone Not Found');
            return redirect()->route('dropzones.index');
        }
        if ($dz->bookings->count()>0 || $dz->jumps->count()>0 || $dz->multimedia->count()>0 || $dz->bookings->count()>0) {
            Session::flash('alert-warning', 'Error: Can NOT delete dropzone in Use');
            return redirect()->route('dropzones.index');
        }
        $dz->delete();
        Session::flash('alert-success', 'Dropzone Deleted Successfully');
        return redirect()->route('dropzones.index');
    }

    /**
     *  DASHBOARDS
     */
    public function dashboard($id)
    {
        $actualDate = Carbon::now("America/Mexico_City");
        $nextmonth = Carbon::now("America/Mexico_City");
        $lastmonth = Carbon::now("America/Mexico_City");

        $bookings = Booking::where('dropzone_id', $id)->get();
        return view('pages/admin/dropzones/bookings')
            ->with('bookings', $bookings)
            ->with('date', $actualDate)
            ->with('dateNext', $nextmonth)
            ->with('dateLast', $lastmonth)
            ;
    }

    public function updateSchedules(Request $request, $id)
    {
        $dz = Dropzone::find($id);
        if ($dz == null) {
            Session::flash('alert-warning', 'Error: Dropzone Not Found');
            return redirect()->back();
        }

        $data = $request->get('schedule');
        if ($data==null) {
            foreach ($dz->schedules as $s) {
                $s->pivot->is_enabled = false;
                $s->update();
                $s->pivot->update();
            }
        } else {
            foreach ($dz->schedules as $s) {
                if (array_key_exists(strval($s->id), $data)) {
                    $s->pivot->is_enabled = true;
                } else {
                    $s->pivot->is_enabled = false;
                }
                $s->update();
                $s->pivot->update();
            }
        }

        Session::flash('alert-success', 'Schedules successfully updated!');
        return redirect()->back();
    }
}
