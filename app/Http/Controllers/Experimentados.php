<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Experimentados extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // MAIN ROUTES
    public function main()
    {
        return redirect()->route('experimentados.licencias');
    }
    //SUBMENU ROUTES
    public function licencias()
    {
        return view('pages/experimentados/licenses');
    }
    public function tramitar()
    {
        return view('pages/experimentados/tramit');
    }
    public function precios()
    {
        return view('pages/experimentados/price');
    }
    public function eventos()
    {
        return view('pages/experimentados/events');
    }
    public function synergy()
    {
        return view('pages/experimentados/synergy');
    }
    public function boletines()
    {
        return view('pages/experimentados/newsletters');
    }


    /*
     * Boogies
     */
    public function boogie()
    {
        return view('pages/experimentados/boogies/main');
    }
    public function boogieNewYear()
    {
        return view('pages/experimentados/boogies/newyears');
    }
    public function boogieHolyWeek()
    {
        return view('pages/experimentados/boogies/ssanta');
    }
    public function boogieNewYears2017()
    {
        return view('pages/experimentados/boogies/newyears2017');
    }
    public function boogieNewYears2018()
    {
        return view('pages/experimentados/boogies/newyears2018');
    }

    public function boogiePayment()
    {
        return view('pages/experimentados/boogies/payment');
    }
    public function boogieRegister()
    {
        return view('pages/experimentados/boogies/register');
    }
    public function boogieRegisterDo(Request $request)
    {
        $rules = array(
            'InputName' => 'required',
            'InputLastName' => 'required',
            'InputEmail' => 'required',
            'InputPhone' => 'required',
            'InputJumps' => 'required',
            'InputLicense' => 'required',
            'InputLicenseNumber' => 'required',
            'InputDropzone' => 'required',
            'InputPreference' => 'required',
            'InputCountry' => 'required',
            'InputTshirt' => 'required',
            'InputDateArrival' => 'required',
            'InputDateDeparture' => 'required',
            /*Contact Data*/
            'InputContactFullName' => 'required',
            'InputContactPhone' => 'required',
            'InputContactEmail' => 'required'
        );

        $validator = Validator::make(Input::all(), $rules);

        // check if the validator failed -----------------------
        if ($validator->fails()) {
            // get the error messages from the validator
            $messages = $validator->messages();

            // redirect our user back to the form with the errors from the validator
            return redirect()->route('boogies.nyear2017.register')
                ->withErrors($validator);
        } else {
            $data = Input::all();
            $locale = LaravelLocalization::getCurrentLocale();


            Mail::send(
                'mail.'.$locale.'.boogie_staff',
                array(
                    'Name'=>$data{'InputName'},
                    'LastName'=>$data{'InputLastName'},
                    'Email'=>$data{'InputEmail'},
                    'Phone'=>$data{'InputPhone'},
                    'Jumps'=>$data{'InputJumps'},
                    'License'=>$data{'InputLicense'},
                    'LicenseNumber'=>$data{'InputLicenseNumber'},
                    'Dropzone'=>$data{'InputDropzone'},
                    'Preference'=>$data{'InputPreference'},
                    'Country'=>$data{'InputCountry'},
                    'Tshirt'=>$data{'InputTshirt'},
                    'DateArrival'=>$data{'InputDateArrival'},
                    'DateDeparture'=>$data{'InputDateDeparture'},
                    'ContactFullName'=>$data{'InputContactFullName'},
                    'ContactPhone'=>$data{'InputContactPhone'},
                    'ContactEmail'=>$data{'InputContactEmail'}
                ),
                function ($m) use ($data) {
                    $m->to('boogie@skydivecuautla.com', 'Boogie 2015')
                        ->subject('Registro de Diver: '.$data['InputName'].' '.$data['InputLastName'])
                        ->cc('reservationform@skydivecuautla.com');
                }
            );

            Mail::send(
                'mail.'.$locale.'.boogie_user',
                array(
                    'Name'=>$data{'InputName'},
                    'LastName'=>$data{'InputLastName'},
                    'Email'=>$data{'InputEmail'},
                    'Phone'=>$data{'InputPhone'},
                    'Jumps'=>$data{'InputJumps'},
                    'License'=>$data{'InputLicense'},
                    'LicenseNumber'=>$data{'InputLicenseNumber'},
                    'Dropzone'=>$data{'InputDropzone'},
                    'Preference'=>$data{'InputPreference'},
                    'Country'=>$data{'InputCountry'},
                    'Tshirt'=>$data{'InputTshirt'},
                    'DateArrival'=>$data{'InputDateArrival'},
                    'DateDeparture'=>$data{'InputDateDeparture'},
                    'ContactFullName'=>$data{'InputContactFullName'},
                    'ContactPhone'=>$data{'InputContactPhone'},
                    'ContactEmail'=>$data{'InputContactEmail'}
                ),
                function ($m) use ($data) {
                    $m->to($data['InputEmail'], $data['InputName'].' '.$data['InputLastName'])
                        ->subject('Registro de Diver: '.$data['InputName'].' '.$data['InputLastName'])
                        ->cc('reservationform@skydivecuautla.com');
                }
            );

            return redirect()->route('boogies.nyear2017.payment')
                ->with('success', 'true')
                ->with($data);
        }
    }
}
