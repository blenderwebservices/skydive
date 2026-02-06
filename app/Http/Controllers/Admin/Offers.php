<?php

namespace App\Http\Controllers\Admin;

use App\Offer;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

const OFFER = 'pages/admin/offers/';

class Offers extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(OFFER.'index')
            ->with('offers', Offer::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(OFFER.'create');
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
            'code' => 'required|max:255',
            'description' => 'required|max:255',
            'type' => 'required|max:255',
            'price' => 'required|numeric',
        ]);

        $offer = Offer::create($request->all());

        if ($offer==null) {
            Session::flash('alert-danger', 'Error: Could not Create Offer');
            return redirect()->route('offers.create');
        }
        Session::flash('alert-success', 'Jump type Created Successfully');
        return redirect()->route('offers.index');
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
        $o = Offer::find($id);
        if ($o==null) {
            Session::flash('alert-warning', 'Error: Offer Does Not Exist');
            return redirect()->route('offer.index');
        }
        return view(OFFER.'edit')->with('offer', $o);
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
        $o = Offer::find($id);
        if ($o==null) {
            Session::flash('alert-warning', 'Error: Jump Type Does Not Exist');
            return redirect()->route('jumps.index');
        }

        $this->validate($request, [
            'code' => 'required|max:255',
            'description' => 'required|max:255',
            'type' => 'required|max:255',
            'price' => 'required|numeric',
        ]);

        $o->code = $request->get('code');
        $o->description = $request->get('description');
        $o->type = $request->get('type');
        $o->price = $request->get('price');
        $o->update();

        Session::flash('alert-success', 'Offer Updated Successfully');
        return redirect()->route('offers.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $o = Offer::find($id);
        if ($o==null) {
            Session::flash('alert-warning', 'Error: Offer Does Not Exist');
            return redirect()->route('jumps.index');
        }
        $o->delete();
        Session::flash('alert-success', 'Offer Deleted Successfully');
        return redirect()->route('offers.index');
    }
}
