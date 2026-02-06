<?php

namespace App\Http\Controllers;

use App\Lead;
use App\Log;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BasicRoutes extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // MAIN ROUTES
    public function landing(Request $request)
    {

        if ($request->cookie('site-selected')==null) {
            return view('pages/landing_final');
        } else {
            return redirect()->route('home');
        }
    }

    public function landingPost(Request $request)
    {
    }

    public function main()
    {
        return view('pages/landing_teques');
    }

    public function avisoPrivacidad()
    {
        return view('pages/terms');
    }

    public function contacto()
    {
        return view('pages/contact');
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
            return Redirect::to('/contacto')
                ->withErrors($validator);
        } else {
            $data = Input::all();
            $locale = LaravelLocalization::getCurrentLocale();


            Mail::send(
                'mail.'.$locale.'.contact_staff',
                array('name'=>$data{'InputName'},
                    'email'=>$data{'InputEmail'},
                    'phone'=>$data{'InputPhone'},
                    'comments'=>$data{'InputComments'}
                ),
                function ($m) use ($data) {
                    $m->to('ursula@skydivecuautla.com', 'Ursula Osnaya')
                        ->subject('Notificacion de Contacto')
                        ->cc('reservationform@skydivecuautla.com')
                        ->from('reservationform@skydivecuautla.com', 'Reservaciones ('.$data['InputName'].')');
                }
            );

            Mail::send(
                'mail.'.$locale.'.contact_user',
                array('name'=>$data{'InputName'},
                    'email'=>$data{'InputEmail'},
                    'phone'=>$data{'InputPhone'},
                    'comments'=>$data{'InputComments'}
                ),
                function ($m) use ($data) {
                    $m->to($data['InputEmail'], $data['InputEmail'])
                        ->subject('Notificacion de Reserva de '.$data['InputName']);
                }
            );

            return redirect()->route('contacto.gracias')
                ->with('success', 'true')
                ->with($data);
        }
    }

    public function contactoConfirm()
    {
        return view('pages/contact-gracias');
    }

    public function servicios()
    {
        return redirect()->route('primersalto.precios');
    }

    public function reservas()
    {
        return view('pages/booking_form');
    }
    public function reservasDo()
    {
        /**
         * RULES
         */

        $rules = array(
            'InputName'             => 'required',
            'InputEmail'            => 'required|email',
            'InputPhone'            => 'required',
            'InputDate'             => 'required',
            'InputPeople'           => 'required',
            'InputVideoOption'      => 'required',
            'InputTypeReservation'  => 'required'
        );

        $validator = Validator::make(Input::all(), $rules);

        // check if the validator failed -----------------------
        if ($validator->fails()) {
            // get the error messages from the validator
            $messages = $validator->messages();

            // redirect our user back to the form with the errors from the validator
            return redirect()->route('reservas')
                ->withErrors($validator);
        } else {
            $data = Input::all();
            $success = 'true';
            $sucjecttext = 'Reserva de '.$data{'InputName'};

            $locale = LaravelLocalization::getCurrentLocale();

            Mail::send(
                'mail.'.$locale.'.reservation_staff',
                array('name'=>$data{'InputName'},
                    'email'=>$data{'InputEmail'},
                    'phone'=>$data{'InputPhone'},
                    'date'=>$data{'InputDate'},
                    'people'=>$data{'InputPeople'},
                    'videoOption'=>$data{'InputVideoOption'},
                    'comments'=>$data{'InputComments'},
                    'type'=>$data{'InputTypeReservation'}
                ),
                function ($m) use ($data) {
                    $m->to('ursula@skydivecuautla.com', 'Ursula Osnaya')
                        ->subject('Notificacion de Reserva de '.$data['InputName'])
                        ->cc('reservationform@skydivecuautla.com')
                        ->from('reservationform@skydivecuautla.com', 'Reservaciones ('.$data['InputName'].')');
                }
            );

            Mail::send(
                'mail.'.$locale.'.reservation_user',
                array('name'=>$data{'InputName'},
                    'email'=>$data{'InputEmail'},
                    'phone'=>$data{'InputPhone'},
                    'date'=>$data{'InputDate'},
                    'people'=>$data{'InputPeople'},
                    'videoOption'=>$data{'InputVideoOption'},
                    'comments'=>$data{'InputComments'},
                    'type'=>$data{'InputTypeReservation'}
                ),
                function ($m) use ($data) {
                    $m->to($data['InputEmail'], $data['InputEmail'])
                        ->subject('Notificacion de Reserva de '.$data['InputName']);
                }
            );

            return redirect()->route('reservas')
                ->with($success)
                ->with($data);
        }
    }

    /*
     * Landings PROMO
     */
    public function landingPromoUnam()
    {
        return view('pages/landings/1-unam');
    }
    public function landingPromoUnamDo(Request $request)
    {
        $this->validate($request, [
            'inputName'             => 'required',
            'inputLastName'            => 'required',
            'inputGender'            => 'required',
            'inputEmail'             => 'required|email',
            'inputPhone'           => 'required|numeric',
            'inputAge'      => 'required',
        ]);

        $newLead = new Lead();
        $newLead->promo_code = 'VDP_UNAM';
        $newLead->first_name = $request->get('inputName');
        $newLead->last_name = $request->get('inputLastName');
        $newLead->phone = $request->get('inputPhone');
        $newLead->email = $request->get('inputEmail');
        $newLead->age = $request->get('inputAge');
        $newLead->sex = $request->get('inputGender');
        $newLead->state = 'CDMX';
        $newLead->country = 'México';
        $newLead->source = 'ONLINE FORM';
        $newLead->flag_subs = ($request->get('inputSubscribe')!=null) ? true : false;
        $newLead->save();

        Session::flash('alert-success', '¡Formulario Enviado Satisfactoriamente! En unos minutos nos pondremos en contacto contigo.');
        return redirect()->back();
    }
}
