<?php

namespace App\Http\Controllers\Admin;

use App\Multimedia;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

const MUL = 'pages/admin/multimedia/';

class MultimediaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(MUL.'index')->with('mul', Multimedia::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(MUL.'create');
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
            'name' => 'required|max:255|unique:multimedia',
            'price' => 'required|numeric',
        ]);

        $mul = Multimedia::create($request->all());

        if ($mul==null) {
            Session::flash('alert-danger', 'Error: Could not Create Multimedia');
            return redirect()->route('multimedia.create');
        }
        Session::flash('alert-success', 'Multimedia Package Created Successfully');
        return redirect()->route('multimedia.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $m = Multimedia::find($id);
        if ($m==null) {
            Session::flash('alert-warning', 'Error: Multimedia Package not Found');
            return redirect()->route('multimedia.index');
        }
        return view(MUL.'edit')->with('m', $m);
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
        $m = Multimedia::find($id);
        if ($m==null) {
            Session::flash('alert-warning', 'Error: Multimedia Package not Found');
            return redirect()->route('multimedia.index');
        }

        $this->validate($request, [
            'description' => 'required|max:255',
            'name' => 'required|max:255',
            'price' => 'required|numeric',
        ]);

        $m->description = $request->get('description');
        $m->name = $request->get('name');
        $m->price = $request->get('price');

        $m->update();

        if ($m==null) {
            Session::flash('alert-danger', 'Error: Could not Update Multimedia Package');
            return redirect()->route('multimedia.create');
        }
        Session::flash('alert-success', 'Multimedia Package Updated Successfully');
        return redirect()->route('multimedia.edit', [$m->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $m = Multimedia::find($id);
        if ($m==null) {
            Session::flash('alert-warning', 'Error: Multimedia Package not Found');
            return redirect()->route('multimedia.index');
        }

        $m->delete();
        Session::flash('alert-success', 'Multimedia Package Deleted Successfully');
        return redirect()->route('multimedia.index');
    }
}
