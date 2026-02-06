<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Instalaciones extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // MAIN ROUTES
    public function main()
    {
        return redirect()->route('instalaciones.dropzone');
    }
    // SUB MENU ROUTES
    public function dropzone()
    {
        return view('pages/instalaciones/dropzones');
    }
    public function staff()
    {
        return view('pages/instalaciones/staff');
    }
    public function aviones()
    {
        return view('pages/instalaciones/planes');
    }
}
