<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SkyUniversity extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // MAIN ROUTES
    public function main()
    {
        return redirect()->route('skydiveuniversity.certificaciones');
    }
    // SUBMENUS ROUTES
    public function certificaciones()
    {
        return view('pages/skyuniversity/certifications');
    }
    public function niveles()
    {
        return view('pages/skyuniversity/levels');
    }
    public function seguridad()
    {
        return view('pages/skyuniversity/security');
    }

    public function contacto()
    {
        return view('pages/skyuniversity/contact');
    }
    public function contactoDo()
    {
        /**
         * RULES
         */

        $rules = array(
            'InputName'         => 'required',          // just a normal required validation
            'InputEmail'        => 'required|email',    // required and must be unique in the ducks table
            'InputPhone'        => 'required',
            'InputComments'     => 'required'          // required and has to match the password field
        );

        $validator = Validator::make(Input::all(), $rules);

        // check if the validator failed -----------------------
        if ($validator->fails()) {
            // get the error messages from the validator
            $messages = $validator->messages();

            // redirect our user back to the form with the errors from the validator
            return Redirect::to('/skydiveuniversity')
                ->withErrors($validator);
        } else {
            $data = Input::all();
            $locale = LaravelLocalization::getCurrentLocale();


            Mail::send(
                'mail'.$locale.'.contact_staff',
                array('name'=>$data{'InputName'},
                    'email'=>$data{'InputEmail'},
                    'phone'=>$data{'InputPhone'},
                    'comments'=>$data{'InputComments'}
                ),
                function ($m) use ($data) {
                    $m->to('escuela@skydivecuautla.com', 'Escuela Paracaidismo')
                        ->subject('Contacto Escuela de Paracaidismo')
                        ->cc('reservationform@skydivecuautla.com')
                        ->from('reservationform@skydivecuautla.com', 'AFF ('.$data['InputName'].')');
                }
            );

            Mail::send(
                'mail'.$locale.'.contact_user',
                array('name'=>$data{'InputName'},
                    'email'=>$data{'InputEmail'},
                    'phone'=>$data{'InputPhone'},
                    'comments'=>$data{'InputComments'}
                ),
                function ($m) use ($data) {
                    $m->to($data['InputEmail'], $data['InputEmail'])
                        ->subject('AFF '.$data['InputName']);
                }
            );

            return redirect()->route('skydiveuniversity.contacto')
                ->with('success', 'true')
                ->with($data);
        }
    }
}
