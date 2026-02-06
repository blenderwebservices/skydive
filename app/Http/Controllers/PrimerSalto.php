<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PrimerSalto extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // MAIN ROUTE
    public function main()
    {
        return redirect()->route('primersalto.tandem');
    }

    // SUB MENUS
    public function tandem()
    {
        return view('pages/primersalto/tandem');
    }
    public function precios()
    {
        return view('pages/primersalto/prices');
    }
    public function multimedia()
    {
        return view('pages/primersalto/photovideo');
    }
    public function promociones()
    {
        return view('pages/primersalto/offers');
    }
    public function vip()
    {
        return view('pages/primersalto/vip');
    }
    public function seguridad()
    {
        return view('pages/primersalto/security');
    }
    public function faqs()
    {
        return view('pages/primersalto/faqs');
    }

    public function regalos()
    {
        return view('pages/main');
    } // THE FUCK IS THIS?
}
