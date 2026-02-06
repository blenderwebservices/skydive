<?php

namespace App\Http\Controllers;

use App\Booking;
use App\Customer;
use App\Dropzone;
use App\Exception;
use App\Jump;
use App\Multimedia;
use App\Offer;
use App\Payment;
use App\Schedule;
use App\User;
use Barryvdh\DomPDF\PDF;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Activation;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Goodby\CSV\Export\Standard\CsvFileObject;
use Goodby\CSV\Export\Standard\Exporter;
use Goodby\CSV\Export\Standard\ExporterConfig;
use Goodby\CSV\Import\Standard\Interpreter;
use Goodby\CSV\Import\Standard\Lexer;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\App;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Validator;
use Barryvdh\DomPDF;

/*
 * GoodBy CSV
 */
use Goodby\CSV\Import\Standard\LexerConfig;

class Admin extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    const UPLOAD_PATH = "uploads";

    /**------------------------
     * AUTHENTICATION ROUTES
     **------------------------*/
    public function auth()
    {
        if (Sentinel::check()!=null) {
            return redirect()->route('home');
        }
        return view('pages/admin/auth/login');
    }
    public function authDo(Request $request)
    {

        $this->validate($request, [
            'email' => 'required|max:255',
            'password' => 'required',
        ]);

        if ($user = Sentinel::stateless(Input::all())) {
            if ($request->filled('remember')) {
                Sentinel::loginAndRemember($user);
            } else {
                Sentinel::login($user);
            }
            if (Activation::exists($user)!=false) {
                Sentinel::logout();
                Session::flash('alert-danger', 'User not Activated..');
                return redirect()->route('home');
            }
            if ($user->is_partner) {
                return redirect()->route('agency.month');
            } else {
                return redirect()->route('home');
            }
        } else {
            Session::flash('alert-danger', 'Invalid Email or Password!');
            return redirect()->route('login');
        }
    }

    public function logOutDo()
    {
        Sentinel::logout();
        return redirect()->route('login');
    }
    public function logOutForceDo($id)
    {
        $user = Sentinel::findUserById($id);

        Sentinel::logout($user, true);

        return redirect()->back();
    }

    public function register()
    {
        return view('pages/admin/auth/register');
    }
    public function registerDo(Request $request)
    {

        $this->validate($request, [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|max:255|unique:users',
            'password' => 'required',
        ]);

        $data = $request->all();
        Sentinel::register($data);

        Session::flash('alert-success', 'User Registered Successfully!, Wait for the Webmaster to Activate your Account');
        return  redirect()->route('register');
    }

    public function resetPass()
    {
        return view('pages/admin/auth/reset');
    }
    public function resetPassDo(Request $request)
    {
        $hasher = Sentinel::getHasher();

        $oldPassword = $request->get('old_password');
        $password = $request->get('password');
        $passwordConf = $request->get('password_confirmation');

        $user = Sentinel::getUser();

        if (!$hasher->check($oldPassword, $user->password) || $password != $passwordConf) {
            Session::flash('error', 'Check input is correct.');
            return View::make('passwords/reset');
        }

        Sentinel::update($user, array('password' => $password));

        return redirect()->route('home');
    }

    /**------------------------
     * MAIN DASHBOARD ROUTES
     **------------------------*/

    public function main()
    {
        $user = Sentinel::getUser();

        if ($user->is_partner == true) {
            return redirect()->route('agency.month', [$user->dropzone]);
        }

        if ($user->inRole('sj-seller')) {
            return redirect()->route('secondjump.main');
        } elseif ($user->inRole('partners')) {
            return redirect()->route('partner.month', [$user->dropzone]);
        } elseif ($user->inRole('staff-dz-divers')) {
            return redirect()->route('check.diver.main', [$user->dropzone]);
        } elseif ($user->inRole('staff-file-access')) {
            return redirect()->route('download.files.date', [ $user->dropzone, Carbon::now()->format('Y-m-d') ]);
        } else {
            $dropzones = Dropzone::all();
            return view('pages/admin/dashboard')
                ->with('dropzones', $dropzones);
        }
    }

    public function mainMonth($iDz = 1)
    {
        $dropzone = Dropzone::find($iDz);
        return view('pages/admin/calendar')
            ->with('dzs', Dropzone::all(['id','name']))
            ->with('dz', $dropzone);
    }

    public function mainDz($iDz, $week = null)
    {
        $dropzone = Dropzone::find($iDz);
        if (!$week) {
            if (Carbon::today()->dayOfWeek==Carbon::MONDAY) {
                $weekStart=Carbon::today();
            } else {
                $weekStart = Carbon::parse('last monday');
            }
        } else {
            $week = Carbon::parse($week);
            if ($week->dayOfWeek==Carbon::MONDAY) {
                $weekStart=$week;
            } else {
                $weekStart = Carbon::parse('last monday');
            }
        }

        if ($dropzone == null) {
            return redirect()->route('home');
        }

        return view('pages/admin/dashboard_dz')
            ->with('dz', $dropzone)
            ->with('weekStart', $weekStart);
    }

    public function viewDate($iDz, $date)
    {
        if (!$iDz) {
            return redirect()->route('home');
        }
        if (!$date) {
            return redirect()->route('home');
        }
        if (Sentinel::inRole('agency')) {
            return redirect()->route('home');
        }
        if (Sentinel::inRole('partner')) {
            return redirect()->route('home');
        }

        $dropzone = Dropzone::find($iDz);
        if ($dropzone==null) {
            return redirect()->back();
        }

        $myDate = Carbon::parse($date);
        $bookings = $dropzone
                        ->bookings()
                        ->where('jump_date', $myDate)
                        ->where('is_pending', false)
                        ->orderBy('jump_time')
                        ->get();

        return view('pages/admin/bookings/byDate')
            ->with('dz', $dropzone)
            ->with('bookings', $bookings)
            ->with('date', $date);
    }

    public function viewDateRange($iDz, $dateStart, $dateEnds)
    {
        if (!$iDz) {
            return redirect()->route('home');
        }
        if (!$dateStart) {
            return redirect()->route('home');
        }
        if (!$dateEnds) {
            return redirect()->route('home');
        }

        $dropzone = Dropzone::find($iDz);
        if ($dropzone==null) {
            return redirect()->back();
        }

        $myDateStart = Carbon::parse($dateStart);
        $myDateEnds = Carbon::parse($dateEnds);
        $bookings = $dropzone->bookings()->where('jump_date', '>', $myDateStart)->where('jump_date', '>', $myDateEnds)->orderBy('jump_time')->orderBy('jump_time')->get();

        return view('pages/admin/bookings/byDate')
            ->with('dz', $dropzone)
            ->with('date', $dateStart.' - '.$dateEnds)
            ->with('bookings', $bookings);
    }

    public function viewHour($iDz, $date, $hour)
    {
        if (!$iDz) {
            return redirect()->route('home');
        }
        if (!$date) {
            return redirect()->route('home');
        }
        if (!$hour) {
            return redirect()->route('home');
        }

        $dropzone = Dropzone::find($iDz);
        if ($dropzone==null) {
            return redirect()->back();
        }

        $myDate = Carbon::parse($date);
        $bookings = $dropzone->bookings()->where('jump_date', $myDate)->where('jump_time', $hour)->orderBy('jump_time')->get();
        $schedule = $dropzone->getSchedulesHours($myDate->format('l'), $hour)->id;

        return view('pages/admin/bookings/byTime')
            ->with('dz', $dropzone)
            ->with('date', $myDate)
            ->with('hour', $hour)
            ->with('schedule', $schedule)
            ->with('bookings', $bookings);
    }

    public function generateDateFiles($iDz, $date)
    {
        if (!$iDz) {
            return redirect()->route('home');
        }
        if (!$date) {
            return redirect()->route('home');
        }

        $dropzone = Dropzone::find($iDz);
        if ($dropzone==null) {
            return redirect()->back();
        }

        $myDate = Carbon::parse($date);
        $bookings = $dropzone
                        ->bookings()
                        ->where('jump_date', $myDate)
                        ->where('is_pending', false)
                        ->orderBy('jump_time')
                        ->get();

        $pdf = App::make('dompdf.wrapper');

        $pdf->loadView('pdf/reservations', ['bookings'=>$bookings,'dz'=>$dropzone, 'date'=>$myDate])
            ->setPaper('letter', 'landscape');

        return $pdf->download('Reservaciones-'.$dropzone->name.'-'.$date.'.pdf');
    }

    public function generateDateCsv($iDz, $date)
    {
        if (!$iDz) {
            return redirect()->route('home');
        }
        if (!$date) {
            return redirect()->route('home');
        }

        $dropzone = Dropzone::find($iDz);
        if ($dropzone==null) {
            return redirect()->back();
        }

        $headers = [
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0'
            ,   'Content-type'        => 'text/csv'
            ,   'Content-Disposition' => 'attachment; filename=bookings.csv'
            ,   'Expires'             => '0'
            ,   'Pragma'              => 'public'
        ];

        $filename = 'Reservaciones_'.$dropzone->name.'_'.$date.'.csv';
        $csvconfig = new ExporterConfig();
        $csvconfig->setDelimiter("|")
            ->setEscape("\\")
            ->setFromCharset('UTF-8')
            ->setToCharset('UTF-8')
            ->setFileMode(CsvFileObject::FILE_MODE_WRITE);
        $exporter = new Exporter($csvconfig);

        $myDate = Carbon::parse($date);
        $bookings = $dropzone
                        ->bookings()
                        ->where('jump_date', $myDate)
                        ->where('is_pending', false)
                        ->orderBy('jump_time')
                        ->get();

        $zoneFile = array();
        array_push($zoneFile, array(
            'code',
            'fecha_reserva',
            'nombre',
            'apellido',
            'email',
            'deposito',
            'fecha_salto',
            'horario',
            'precio',
            'video',
            'personas',
            'videos',
            'referencia',
            'id_salto',
            'desc_salto'));
        foreach ($bookings as $b) {
            $code = $b->code;
            $fres = $b->created_at->format('d/m/Y');
            $refe = $b->getLeader()->first_name.' '.$b->getLeader()->last_name;
            $jdat = $b->jump_date->format('d/m/Y h:i:s \a\. \m\.');
            $jtim = $b->jump_time;
            $qnty = $b->customers->count();
            $pric = number_format($b->getJump()->desired_price, 2, '.', '');

            foreach ($b->customers as $c) {
                array_push(
                    $zoneFile,
                    array(
                        $code,
                        $fres,
                        $c->first_name,
                        $c->last_name,
                        $c->email,
                        '0.00',
                        $jdat,
                        $jtim,
                        ($c->pivot->has_price!=null) ? number_format($c->pivot->has_price, 2, '.', '') : $pric,
                        '',
                        $qnty,
                        '',
                        $refe,
                        $b->getJump()->id,
                        $b->getJump()->type
                    )
                );
            }
        }
        $exporter->export($filename, $zoneFile);

        return Response::download($file = $filename, $filename, $headers);
    }

    public function searchCode(Request $request)
    {
        if ($request->get('code')==null) {
            return redirect()->route('home');
        }
        $code = $request->get('code');
        $b = Booking::where('code', $code)
            ->whereNull('booking.deleted_at')
            ->first();
        if ($b==null) {
            Session::flash('alert-danger', 'Error. Booking Not Found');
            return redirect()->back();
        }

        return redirect()->route('bookings.info', $b->id);
    }

    public function searchName(Request $request)
    {
        if ($request->get('name')==null) {
            return redirect()->route('home');
        }
        $name = $request->get('name');
        $b = Booking::where('booking.org_name', 'LIKE', '%'.$name.'%')
            ->whereNull('booking.deleted_at')
            ->get();

        if ($b==null) {
            Session::flash('alert-danger', 'Error. Not Found');
            return redirect()->back();
        }
        
        if ($b!=null) {
            return view('pages/admin/bookings/bySearch')->with('bs', $b);
        } else {
            Session::flash('alert-danger', 'Error. Booking Not Found');
            return redirect()->route('bookings.info', $b->id);
        }
    }

    /** ----------------------- *
     * AGENCIES
     * ------------------------ */
    public function agencyMonth($iDz = 0)
    {
        $currUser = Sentinel::getUser();
        if (!$currUser->is_partner) {
            Session::flash('alert-warning', 'Permission Denied. You are not an Agency.');
            return redirect()->route('home');
        }
        if ($iDz==0) {
            if ($iDz == $currUser->dropzone) {
                $dropzone = Dropzone::find(1);
                return view('pages/admin/agency/calendar')
                    ->with('dzs', Dropzone::all(['id','name']))
                    ->with('dz', $dropzone);
            } else {
                $dropzone = Dropzone::find($currUser->dropzone);
                return view('pages/admin/agency/calendar')
                    ->with('dzs', Dropzone::all(['id','name']))
                    ->with('dz', $dropzone);
            }
        } else {
            if ($iDz==$currUser->dropzone or $currUser->dropzone==0) {
                if ($currUser->dropzone==0) {
                    $dropzone = Dropzone::find($iDz);
                } else {
                    $dropzone = Dropzone::find($currUser->dropzone);
                }
                return view('pages/admin/agency/calendar')
                    ->with('dzs', Dropzone::all(['id','name']))
                    ->with('dz', $dropzone);
            } else {
                Session::flash('alert-danger', 'Permission Denied.');
                return redirect()->route('agency.month', [$currUser->dropzone]);
            }
        }
    }

    public function agencyNewBooking($d, $h, $date)
    {
        $dz=Dropzone::find($d);
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back();
        }
        $currUser = Sentinel::getUser();
        if ($currUser->dropzone!=$d and $currUser->dropzone!=0) {
            Session::flash('alert-danger', 'Permission Denied to this Dropzone');
            return redirect()->back();
        }
        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $sc = $dz->exceptions()->where('hour', $h)->where('date', $mydate)->first();
        if ($sc==null) {
            $sc = $dz->schedules()->where('hour', $h)->where('day_week', $days[$mydate->dayOfWeek])->first();
            if ($sc==null) {
                Session::flash('alert-danger', 'Error. Schedule not Found');
                return redirect()->back();
            }
        }

        return view('pages/admin/agency/stepOne')
            ->with('dz', $dz)
            ->with('sc', $sc)
            ->with('date', $date)
            ;
    }

    public function agencyNewBookingTwo(Request $request, $d, $h, $date)
    {
        $dz=Dropzone::find($d);
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back();
        }
        $currUser = Sentinel::getUser();
        if ($currUser->dropzone!=$d and $currUser->dropzone!=0) {
            Session::flash('alert-danger', 'Permission Denied to this Dropzone');
            return redirect()->back();
        }

        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $sc = $dz->exceptions()->where('hour', $h)->where('date', $mydate)->first();
        if ($sc==null) {
            $sc = $dz->schedules()->where('hour', $h)->where('day_week', $days[$mydate->dayOfWeek])->first();
            if ($sc==null) {
                Session::flash('alert-danger', 'Error. Schedule not Found');
                return redirect()->back();
            }
        }

        $jump_date = Carbon::parse($date);
        $pax = $dz->getBookingsPaxHours($date, $sc->hour);
        $people = $request->get('people');
        if ($people==null || ($people>$sc->capacity-$pax and ( !Sentinel::inRole('admin') and !Sentinel::inRole('moderator') ) )) {
            Session::flash('alert-danger', 'Error. Schedule Full!');
            return redirect()->back();
        }

        return view('pages/admin/agency/stepTwo')
            ->with('dz', $dz)
            ->with('js', $dz->jumps()->first())
            ->with('ss', $sc)
            ->with('jd', $jump_date)
            ->with('qty', $people);
    }

    public function agencyNewBookingThree(Request $request)
    {

        $dz=Dropzone::find($request->get('dropzone'));
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back();
        }

        $this->validate($request, [
            'dropzone' => 'required',
            'people' => 'required',
            'budget' => 'required',
            'jump_type' => 'required',
            'jump_date' => 'required',
            'jump_time' => 'required',
        ]);

        $jump = Jump::find($request->get('jump_type'));
        if ($jump==null) {
            Session::flash('alert-danger', 'Error. Jump Type Not Found');
            return redirect()->back();
        }
        $express = false;
        if ($request->get('express')!=null) {
            $express = true;
        }

        $qty = $request->get('people');
        $jump_date = Carbon::parse($request->get('jump_date'));
        $jump_time = Carbon::parse($request->get('jump_time'));

        $b = new Booking();
        $b->jump_date = $jump_date;
        $b->jump_time = $jump_time;
        $b->budget = $request->get('budget');
        $b->follow_date = $jump_date->addWeek();
        $b->comments = ($request->get('comments')==null)? 'No Comments' : $request->get('comments');
        $b->is_confirmed = 1;
        $b->is_pending = false;
        $b->seller_id = Sentinel::getUser()->id;

        $dz->bookings()->save($b);

        $b->code = $b->id.str_random(3);
        $b->update();

        for ($i=1; $i<=$qty; $i++) {
            $c = new Customer();

            $c->first_name = ($request->get('first_name'.$i)==null)? 'First Name #'.$i : $request->get('first_name'.$i);
            $c->last_name = ($request->get('last_name'.$i)==null)? 'Last Name #'.$i : $request->get('last_name'.$i);
            $c->identification = ($request->get('identification'.$i)==null)? 'Id #'.$i: $request->get('identification'.$i);
            $c->email = trim(($request->get('email'.$i)==null)? 'Email #'.$i : $request->get('email'.$i));
            $c->phone = ($request->get('phone'.$i)==null)? 'Phone #'.$i : $request->get('phone'.$i);
            $c->phone_work = ($request->get('phone_work'.$i)==null)? 'Phone Work #'.$i : $request->get('phone_work'.$i);
            $c->phone_mobile = ($request->get('phone_mobile'.$i)==null)? 'Phone Mobile #'.$i : $request->get('phone_mobile'.$i);

            if ($request->get('is_leader') == $i) {
                $leader = true;
                $b->org_name = $c->first_name.' '.$c->last_name;
                $b->org_email = trim($c->email);
                $b->org_phone = $c->phone;
                $b->update();
            } else {
                $leader = false;
            }

            $has_price = $jump->desired_price;
            $clave_promo = 0;
            $b->customers()->save(
                $c,
                [
                    'jump_id'=>$jump->id,
                    'multimedia_id'=>null,
                    'is_leader'=>$leader,
                    'has_jumped'=>false,
                    'has_deposit'=>0,
                    'has_price'=>$has_price,
                    'clave_promo'=>$clave_promo,
                'clave_budget'=>'NORMAL']
            );
        }

        /**
         * REGISTER PAYMENT
         */

        $p = new Payment();
        $p->booking_id = $b->id;
        $p->created_at = Carbon::now();
        $p->transaction_string = 'Pago Anticipo en Agencia';

        $p->type = 'Pago Anticipo | '.$b->seller->last_name;
        $p->amount = $qty*$b->seller->is_partner_commission;
        $p->currency = 'MXN';
        $p->additional_data = 'Pago Anticipo | '.$b->seller->last_name.' '.$b->seller->last_name;
        $p->is_verified = true;
        $p->save();

        $cl = $b->getLeader();

        Mail::send(
            'mail/agency_confirmation',
            array('b' => $b),
            function ($m) use ($b, $cl) {
                $m->to($b->org_email, $b->org_name)
                    ->subject('Reservación en '.$b->dropzone->name.' de '.$b->org_name)
                    ->bcc($b->seller->email)
                    ->bcc('info@skydivepuertoescondido.com')
                    ->from('info@skydivecuautla.com', 'Reservaciones '.$b->dropzone->name);
            }
        );

        Session::flash('alert-success', 'Booking #<a href="/admin/bookings/'.$b->code.'/info">'.$b->code.'</a> of '.$b->org_name.' ('.$b->org_email.') Successfully Created');
        return redirect()->route('agency.month', [$dz->id]);
    }

    /**
     *  SECOND JUMPS
     */
    public function sjMain()
    {
        $currUser = Sentinel::getUser();
        if (!$currUser->inRole('sj-seller')) {
            Sentinel::logout();
            Session::flash('alert-warning', 'Permission Denied. You are not an Second Jump Seller.');
            return redirect()->route('home');
        }
        $dropzone = Dropzone::find($currUser->dropzone);
        $bookings = $dropzone->bookings()
                        ->where('created_at', '>=', Carbon::now()->subWeek())
                        ->where('is_pending', true)
                        ->where('seller_id', $currUser->id)
                        ->get();
        return view('pages/admin/secondJump/main')
            ->with('dz', $dropzone)
            ->with('bookings', $bookings);
    }

    public function sjMainDo(Request $request)
    {

        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'dropzone' => 'required',
            'phone' => 'required',
        ]);

        $dz = Dropzone::find($request->get('dropzone'));
        if ($dz==null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->back();
        }

        $jump = $dz->jumps()->first();
        if ($jump==null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->back();
        }

        $jump_date = Carbon::now('America/Mexico_City')->addYear();
        $jump_time = '08:00:00';

        // INICIO New Booking
        $b = new Booking();
        $b->code = 'SS-'.str_random(4);
        $b->jump_date = $jump_date;
        $b->jump_time = $jump_time;
        $b->budget = 'SS';
        $b->follow_date = $jump_date->addWeek();
        $b->comments = 'N/A';
        $b->is_confirmed = 3; // Crear usuario onlinebooking
        $b->seller_id = Sentinel::getUser()->id;
        if ($dz->getPromoActive()!=null) {
            $b->promo_id = $dz->getPromoActive()->id;
        }

        $b->is_pending = true;

        $b->org_name = $request->get('first_name').' '.$request->get('last_name');
        $b->org_email = $request->get('email');
        $b->org_phone = $request->get('phone');

        $dz->bookings()->save($b);

        $c = new Customer();
        $c->first_name = $request->get('first_name');
        $c->last_name = $request->get('last_name');
        $c->email = $request->get('email');
        $c->phone = $request->get('phone');
        $c->phone_work = '123'.str_random(4);
        $c->phone_mobile = '123'.str_random(4);
        $b->customers()->save(
            $c,
            [
                'jump_id'=>$jump->id,
                'multimedia_id'=>null,
                'is_leader'=>true,
                'has_jumped'=>false,
                'has_price'=>1800,
                'clave_budget'=>'SS',
            ]
        );

        $p = new Payment();
        $p->booking_id = $b->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->type = 'Segundo Salto';
        $p->transaction_string = 'Adelanto Segundo Salto';
        $p->concept = 'Pago Adelanto Segundo Salto';
        $p->amount = 200;
        $p->currency = 'MXN';
        $p->is_verified = true;
        $p->save();

        $subject = 'Registro de Segundo Salto de '.$b->org_name.' en '.$b->dropzone->name;

        Mail::send(
            'mail/associate_notification',
            array('b' => $b),
            function ($m) use ($b, $subject) {
                $m->to($b->org_email, $b->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject($subject);
            }
        );

        Session::flash('alert-success', 'Booking #'.$b->code.' Successfully Created');
        return redirect()->route('secondjump.main');
    }

 /** ----------------------- *
     * PARTNERS
     * ------------------------ */
    public function partnersMonth($iDz = null, $week = null)
    {
        $currUser = Sentinel::getUser();
        $weekStart;
        if (!$week) {
            if (Carbon::today()->dayOfWeek==Carbon::MONDAY) {
                $weekStart=Carbon::today();
            } else {
                $weekStart = Carbon::parse('last monday');
            }
        } else {
            $weekParsed = Carbon::parse($week);
            $weekStart = $weekParsed->startOfWeek();
        }

        if ($iDz==null) {
            Session::flash('alert-danger', 'Permission Denied.');
            return redirect()->route('partner.month', [$currUser->dropzone]);
        }

        if ($iDz==$currUser->dropzone or $currUser->dropzone==0) {
            $dropzone = Dropzone::find($currUser->dropzone);
            return view('pages/admin/partnerSeller/calendar')
                ->with('dz', $dropzone)
                ->with('weekStart', $weekStart);
        } else {
            Session::flash('alert-danger', 'Permission Denied.');
            return redirect()->route('partner.month', [$currUser->dropzone]);
        }
    }

    public function partnersNewBooking($d, $h, $date)
    {
        $dz=Dropzone::find($d);
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back();
        }
        $currUser = Sentinel::getUser();
        if ($currUser->dropzone!=$d and $currUser->dropzone!=0) {
            Session::flash('alert-danger', 'Permission Denied to this Dropzone');
            return redirect()->back();
        }
        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $sc = $dz->exceptions()->where('hour', $h)->where('date', $mydate)->first();
        if ($sc==null) {
            $sc = $dz->schedules()->where('hour', $h)->where('day_week', $days[$mydate->dayOfWeek])->first();
            if ($sc==null) {
                Session::flash('alert-danger', 'Error. Schedule not Found');
                return redirect()->back();
            }
        }

        return view('pages/admin/partnerSeller/stepOne')
            ->with('dz', $dz)
            ->with('sc', $sc)
            ->with('date', $date)
            ;
    }

    public function partnersNewBookingTwo(Request $request, $d, $h, $date)
    {
        $dz=Dropzone::find($d);
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back();
        }
        $currUser = Sentinel::getUser();
        if ($currUser->dropzone!=$d and $currUser->dropzone!=0) {
            Session::flash('alert-danger', 'Permission Denied to this Dropzone');
            return redirect()->back();
        }

        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $sc = $dz->exceptions()->where('hour', $h)->where('date', $mydate)->first();
        if ($sc==null) {
            $sc = $dz->schedules()->where('hour', $h)->where('day_week', $days[$mydate->dayOfWeek])->first();
            if ($sc==null) {
                Session::flash('alert-danger', 'Error. Schedule not Found');
                return redirect()->back();
            }
        }

        $jump_date = Carbon::parse($date);
        $pax = $dz->getBookingsPaxHours($date, $sc->hour);
        $people = $request->get('people');
        if ($people==null || ($people>$sc->capacity-$pax and ( !Sentinel::inRole('admin') and !Sentinel::inRole('moderator') ) )) {
            Session::flash('alert-danger', 'Error. Schedule Full!');
            return redirect()->back();
        }

        return view('pages/admin/partnerSeller/stepTwo')
            ->with('dz', $dz)
            ->with('js', $dz->jumps()->get())
            ->with('ss', $sc)
            ->with('jd', $jump_date)
            ->with('qty', $people);
    }

    public function partnersNewBookingThree(Request $request)
    {

        $dz=Dropzone::find($request->get('dropzone'));
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back();
        }

        $this->validate($request, [
            'dropzone' => 'required',
            'people' => 'required',
            'budget' => 'required',
            'jump_type' => 'required',
            'jump_date' => 'required',
            'jump_time' => 'required',
        ]);

        $jump = Jump::find($request->get('jump_type'));
        if ($jump==null) {
            Session::flash('alert-danger', 'Error. Jump Type Not Found');
            return redirect()->back();
        }
        $express = false;
        if ($request->get('express')!=null) {
            $express = true;
        }

        $qty = $request->get('people');
        $jump_date = Carbon::parse($request->get('jump_date'));
        $jump_time = Carbon::parse($request->get('jump_time'));

        $b = new Booking();
        $b->jump_date = $jump_date;
        $b->jump_time = $jump_time;
        $b->budget = $request->get('budget');
        $b->follow_date = $jump_date->addWeek();
        $b->comments = ($request->get('comments')==null)? 'No Comments' : $request->get('comments');
        $b->is_confirmed = 1;
        $b->is_pending = false;
        $b->seller_id = Sentinel::getUser()->id;

        $dz->bookings()->save($b);

        $b->code = $b->id.str_random(3);
        $b->update();

        for ($i=1; $i<=$qty; $i++) {
            $c = new Customer();
            $reference = "";
            if (Sentinel::getUser()->reference != null) {
                $reference = Sentinel::getUser()->reference;
            }

            $c->first_name = ($request->get('first_name'.$i)==null)? 'First Name #'.$i : $reference.' '.$request->get('first_name'.$i);
            $c->last_name = ($request->get('last_name'.$i)==null)? 'Last Name #'.$i : $request->get('last_name'.$i);
            $c->identification = ($request->get('identification'.$i)==null)? 'Id #'.$i: $request->get('identification'.$i);
            $c->email = trim(($request->get('email'.$i)==null)? 'Email #'.$i : $request->get('email'.$i));
            $c->phone = ($request->get('phone'.$i)==null)? 'Phone #'.$i : $request->get('phone'.$i);
            $c->phone_work = ($request->get('phone_work'.$i)==null)? 'Phone Work #'.$i : $request->get('phone_work'.$i);
            $c->phone_mobile = ($request->get('phone_mobile'.$i)==null)? 'Phone Mobile #'.$i : $request->get('phone_mobile'.$i);

            if ($request->get('is_leader') == $i) {
                $leader = true;
                $b->org_name =  $c->first_name.' '.$c->last_name;
                $b->org_email = trim($c->email);
                $b->org_phone = $c->phone;
                $b->update();
            } else {
                $leader = false;
            }

            $has_price = $jump->desired_price;
            $clave_promo = 0;

            $b->customers()->save(
                $c,
                [
                    'jump_id'=>$jump->id,
                    'multimedia_id'=>null,
                    'is_leader'=>$leader,
                    'has_jumped'=>false,
                    'has_deposit'=>0,
                    'has_price'=>$has_price,
                    'clave_promo'=>$clave_promo,
                'clave_budget'=>'NORMAL']
            );
        }

        $cl = $b->getLeader();


        $template = "";
        $subject = "";
        if ($express) {
            $template = "mail/booking_express";
            $subject = 'Confirmación de Reservación Express, '.$b->org_name;
        } else {
            $template = $jump->template_mail."/1-reservation";
            $subject = 'Reserva de '.$b->org_name;
        }

        $from = "";
        switch ($b->dropzone_id) {
            case 1:
                $from = "reservas_cuautla@skydivecuautla.com";
                break;
            case 2:
                $from = "reservas_puebla@skydivecuautla.com";
                break;
            case 3:
            default:
                $from = "reservas_puerto@skydivecuautla.com";
        }

        switch ($b->dropzone_id) {
            case 1:
                $file = [
                    "pdf/SKYDIVE_CUAUTLA-min.pdf",
                    "Skydive_Cuautla.pdf",
                    "application/pdf"
                ];
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject, $file, $from) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($file[0], ['as' => $file[1], 'mime' => $file[2]])
                            ->from($from, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            case 2:
                $files = [
                    [
                        "pdf/SKYDIVE_PUEBLA-min.pdf",
                        "Skydive_Puebla.pdf",
                        "application/pdf"
                    ],
                    [
                        "pdf/XTREMO.pdf",
                        "Parque_Xtremo.pdf",
                        "application/pdf"
                    ]
                ];
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject, $files, $from) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]])
                            ->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]])
                            ->from($from, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            case 3:
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject, $from) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from($from, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            default:
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject, $from) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from($from, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
        }

        Session::flash('alert-success', 'Booking #'.$b->code.' Successfully Created');
        return redirect()->route('agency.month', [$dz->id]);
    }


    /**
     * SECOND JUMPS DASHBOARD
     */
    /**------------------------
     * TEST ROUTES
     **------------------------*/
    public function testPost()
    {
        $days = ['MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY','SUNDAY'];
        $carbon = Carbon::now();
        /* Dropzones
        $dz = new Dropzone();

        $dz->name = 'Skydive Cuautla';
        $dz->description = 'Skydive Cuautla Dropzone';
        $dz->save();

        return $dz;*/

        /* Booking
        $bo = new Booking();

        $bo->code = str_random(6);
        $bo->jump_date = $carbon->toDateString();
        $bo->jump_time = $carbon->toTimeString();
        $bo->budget = str_random(6);
        $bo->follow_date = $carbon->toDateString();
        $bo->comments = str_random(50);
        $bo->is_confirmed= true;

        $bo->save();
        */

        $bo = Booking::find(3);
        /* Customer
        $cus = new Customer();

        $cus->first_name = str_random(10);
        $cus->last_name = str_random(10);
        $cus->identification = str_random(10);
        $cus->email = str_random(10);
        $cus->phone = str_random(10);
        $cus->phone_work = str_random(10);
        $cus->phone_mobile = str_random(10);

        $cus->save();

        $j = Jump::find(1);
        $m = Multimedia::find(1);

        $bo->customers()
            ->attach($cus->id,
                ['jump_id' => $j->id,
                    'multimedia_id' => $m->id,
                    'is_leader' => true,
                    'has_confirmed' => true,
                    'has_jumped' => false]);

        */

        $bo->customers();

        $cus = $bo->customers()->first();

        /* Multimedia
        $dz = Dropzone::find(1);
        $mu = new Multimedia();

        $mu->name = str_random(10);
        $mu->description = str_random(20);
        $mu->price = 1700;

        $mu->save();
        $dz->multimedia()->attach($mu);
        */

        /* Jump
        $j = Jump::find(1);
        $ex = $j->dropzones()->first();
        */
    }

    public function getImportExcel()
    {
        return view('pages/admin/import');
    }
    public function postImportExcel(Request $request)
    {

        if ($request->hasFile('database')) {
            $file = $request->file('database');
            $file = $request->file('database');
            $file = $file->move(self::UPLOAD_PATH.'/csv-data', 'Data'.Carbon::now()->format('Ymd-H:i:s').'.'.$file->getClientOriginalExtension());
            Session::flash('alert-success', 'File Saved in ('.self::UPLOAD_PATH.'/csv-data'.') Directory as ('.$file->getFilename().')');
            $config = new LexerConfig();
            $config
                ->setDelimiter("\t")
                ->setEnclosure("\"")
                ->setEscape("\\");

            $lexer = new Lexer($config);

            $interpreter = new Interpreter();
            $interpreter->unstrict();

            /*
            $column[0] = code
            $column[1] = fecha_reservacion
            $column[2] = fecha_salto
            $column[3] = hora_salto
            $column[4] = price
            $column[5] = confirmado
            $column[6] = nombre
            $column[7] = apellido
            $column[8] = email
            $column[9] = telefono
            $column[10] = celular
            $column[11] = seller
            $column[12] = comments
            $column[13] = cant_personas
            $column[14] = referencia ** altitude ** PROMO_CODE
            $column[15] = is_leader
            $column[16] = id usuario **
            $column[17] = zona de salto
            */
            $interpreter->addObserver(function (array $columns) {

                if ((Booking::where('code', $columns[0])->first()==null)) {
                    $newBook = new Booking();
                    $newBook->code = $columns[0];
                    $newBook->jump_date = Carbon::createFromFormat('Y-m-d H:i:s.u', $columns[2]);
                    $newBook->jump_time = Carbon::createFromFormat('H:i:s', $columns[3]);
                    $newBook->budget = $columns[9]!=null ? $columns[9] : '-' ;
                    $newBook->comments = $columns[12]!=null ? $columns[12] : '-' ;
                    $newBook->is_confirmed = $columns[5] == 1 ? 1 : 0 ;
                    $newBook->created_at = Carbon::createFromFormat('Y-m-d H:i:s.u', $columns[1]);

                    if (isset($columns[17])) {
                        switch ($columns[17]) {
                            case 3:
                                $newBook->dropzone_id = 3;
                                break;
                            case 4:
                                $newBook->dropzone_id = 2;
                                break;
                            case 2:
                            default:
                                $newBook->dropzone_id = 1;
                        }
                    } else {
                        $newBook->dropzone_id = 1;
                    }
                    switch ($columns[11]) {
                        case "Karla Osnaya":
                            $newBook->seller_id = 4;
                            break;
                        case "Karla Leyva":
                            $newBook->seller_id = 4;
                            break;
                        case "Ursula Osnaya":
                        default:
                            $newBook->seller_id = 3;
                    }

                    $newBook->save();

                    $c = new Customer();

                    $c->first_name = ($columns[6]==null) ? $newBook->code."-".str_random('5'): $columns[6];
                    $c->last_name = ($columns[7]==null)? $newBook->code."-".str_random('5'): $columns[7];
                    $c->identification = str_random('5');
                    $c->email = ($columns[8]==null)? $newBook->code."-".str_random('5'): $columns[8];
                    $c->phone = ($columns[10]==null)? $newBook->code."-".str_random('5'): $columns[10];

                    if ($columns[15] == 1) {
                        $leader = true;
                    } else {
                        $leader = false;
                    }
                    $newBook->customers()->save(
                        $c,
                        [
                            'jump_id'=>1,
                            'multimedia_id'=>null,
                            'is_leader'=>$leader,
                            'has_jumped'=>false,
                            'has_price'=>$columns[4],
                            'has_deposit'=>0,
                            'clave_promo'=>$columns[14],
                        'clave_budget'=>'NORMAL']
                    );
                } else {
                    $savedBook = Booking::where('code', $columns[0])->first();

                    $c = new Customer();

                    $c->first_name = ($columns[6]==null) ? $savedBook->code."-".str_random('5'): $columns[6];
                    $c->last_name = ($columns[7]==null)? $savedBook->code."-".str_random('5'): $columns[7];
                    $c->identification = str_random('5');
                    $c->email = ($columns[8]==null)? $savedBook->code."-".str_random('5'): $columns[8];
                    $c->phone = ($columns[10]==null)? $savedBook->code."-".str_random('5'): $columns[10];

                    if ($columns[15] == 1) {
                        $leader = true;
                    } else {
                        $leader = false;
                    }
                    $savedBook->customers()->save(
                        $c,
                        [
                            'jump_id'=>1,
                            'multimedia_id'=>null,
                            'is_leader'=>$leader,
                            'has_jumped'=>false,
                            'has_price'=>$columns[4],
                            'has_deposit'=>0,
                            'clave_promo'=>$columns[14],
                            'clave_budget'=>''
                        ]
                    );
                }
            });

            $lexer->parse($file->getPath().'/'.$file->getFilename(), $interpreter);
            return redirect()->back();
        } else {
            Session::flash('alert-danger', 'No File Attached');
            return redirect()->back();
        }
    }

    /**
     * Import Second Jumps
     */
    public function getImportExcelSJ()
    {
        return view('pages/admin/import-sj');
    }
    public function postImportExcelSJ(Request $request)
    {

        if ($request->hasFile('database')) {
            $file = $request->file('database');
            $file = $request->file('database');
            //$file = $file->move(self::UPLOAD_PATH.'/csv-data','Data'.Carbon::now()->format('Ymd-H:i:s').'.'.$file->getClientOriginalExtension());
            //Session::flash('alert-success','File Saved in ('.self::UPLOAD_PATH.'/csv-data'.') Directory as ('.$file->getFilename().')');
            $config = new LexerConfig();
            $config
                ->setDelimiter("\t")
                ->setEnclosure("\"")
                ->setEscape("\\")
                ->setFromCharset('UTF-8')
                ->setToCharset('UTF-8');

            $lexer = new Lexer($config);

            $interpreter = new Interpreter();
            $interpreter->unstrict();

            /*
            $column[0] = Zona
            $column[1] = Nombre
            $column[2] = Fecha
            $column[3] = Vigencia
            $column[4] = Fecha Salto
            $column[5] = Zona salto
            $column[6] = Grupo
            $column[7] = Importe pagado
            $column[8] = Promocion
            $column[9] = x pagar
            $column[10] = Correo electronico
            $column[11] = Telefono
            $column[12] = Notas
            */

            $interpreter->addObserver(function (array $columns) {

                $b = Booking::where('org_email', '%'.$columns[10].'%')
                                ->where('budget', 'SS')
                                ->where('org_name', $columns[1])
                                ->first();

                if ($b==null) {
                    $dz = Dropzone::where('name', 'like', '%'.$columns[0].'%')->first();
                    if ($dz==null) {
                        Session::flash('alert-danger', 'ERROR: Dropzone Not Found!');
                        return redirect()->back();
                    }
                    $jump = $dz->jumps()->first();
                    if ($jump==null) {
                        Session::flash('alert-danger', 'ERROR: Jump Type Not Found!');
                        return redirect()->back();
                    }

                    $newBook = new Booking();
                    $newBook->code ='SS-'.str_random(5);
                    $newBook->created_at = Carbon::createFromFormat('d/m/Y', $columns[2]);
                    $newBook->jump_date = Carbon::createFromFormat('d/m/Y', $columns[3]);
                    $newBook->jump_time = '08:00:00';
                    $newBook->budget = 'SS';
                    $newBook->is_confirmed = 2; // Crear usuario onlinebooking
                    $newBook->seller_id = 1;
                    if ($dz->getPromoActive()!=null) {
                        $newBook->promo_id = $dz->getPromoActive()->id;
                    }
                    $newBook->is_pending = true;

                    $newBook->org_name = $columns[1];
                    $newBook->org_email = $columns[10];
                    $newBook->org_phone = $columns[11];

                    $dz->bookings()->save($newBook);

                    $c = new Customer();
                    $c->first_name = $newBook->org_name;
                    $c->last_name = ' ';
                    $c->email = $newBook->org_email;
                    $c->phone = $newBook->org_phone;
                    $c->phone_work = '123'.str_random(4);
                    $c->phone_mobile = '123'.str_random(4);

                    $has_price = 0;
                    switch ($columns[7]) {
                        case '300':
                            $has_price = 2300;
                            break;
                        case '200':
                        default:
                            $has_price = 1800;
                    }

                    $newBook->customers()->save(
                        $c,
                        [
                            'jump_id'=>$jump->id,
                            'multimedia_id'=>null,
                            'is_leader'=>true,
                            'has_jumped'=>false,
                            'has_price'=>$has_price,
                            'clave_budget'=>'SS',
                        ]
                    );

                    $p = new Payment();
                    $p->booking_id = $newBook->id;
                    $p->created_at = Carbon::now('America/Mexico_City');
                    $p->type = 'Segundo Salto';
                    $p->transaction_string = 'Adelanto Segundo Salto';
                    $p->concept = 'Pago Adelanto Segundo Salto';
                    $p->amount = intval($columns[7]);
                    $p->currency = 'MXN';
                    $p->is_verified = true;
                    $p->save();

                    $subject = 'Registro de Segundo Salto de '.$newBook->org_name.' en '.$newBook->dropzone->name;

                    /*
                    Mail::send('mail/associate_notification',
                        array('b' => $newBook),
                        function ($m) use($newBook,$subject) {
                            $m->to($newBook->org_email,$newBook->org_name)
                                ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                ->subject($subject);
                        });*/

                    Session::flash('alert-success', 'Booking #'.$newBook->code.' Successfully Created');
                    return redirect()->route('dz', [$dz->id]);
                } else {
                    Session::flash('alert-info', 'Second Jump for '.$b->org_name.' has already be registered. CODE: '.$b->code);
                }
            });
            $lexer->parse($file->getPath().'/'.$file->getFilename(), $interpreter);
            return redirect()->back();
        } else {
            Session::flash('alert-danger', 'No File Attached');
            return redirect()->back();
        }
    }

    public function getSetSchedules()
    {
        return view('pages/admin/setSchedules');
    }
    public function postSetSchedules(Request $request)
    {

        $this->validate($request, [
            'inputDz' => 'required',
            'inputDay' => 'required',
            'inputHourStarts' => 'required',
            'inputHourEnds' => 'required',
            'inputPlaces' => 'required|numeric',
        ]);

        $dz = Dropzone::find($request->get('inputDz'));
        $day = $request->get('inputDay');
        $hourIni = Carbon::parse($request->get('inputHourStarts'));
        $hourEnd = Carbon::parse($request->get('inputHourEnds'));
        $places = $request->get('inputPlaces');

        $max = $hourIni->diffInHours($hourEnd);
        for ($i = 0; $i<=$max; $i++) {
            $s = $this->isScheduleDayHour($day, $hourIni, $places);
            if ($s==null) {
                $snew = new Schedule();
                $snew->hour = $hourIni;
                $snew->description = $dz->description;
                $snew->day_week = $day;
                $snew->capacity = $places;
                $snew->is_enabled = true;
                $snew->save();

                $dz->schedules()->attach($snew);
            } else {
                if ($dz->schedules()->where('id', $s->id)->first()!=null) {
                    // Do Something?
                } else {
                    $dz->schedules()->attach($s);
                }
            }
            $hourIni->addHour();
        }


        Session::flash('alert-success', 'Schedules for Drop Zone '.$dz->name.' Updated Successfully!');
        return redirect()->back();
    }

    public function setExceptionsGet()
    {
        return view('pages/admin/setExceptions');
    }
    public function setExceptionsPost(Request $request)
    {

        $this->validate($request, [
            'inputDz' => 'required',
            'inputDateStarts' => 'required',
            'inputDateEnds' => 'required',
            'inputHour' => 'required',
            'inputPlaces' => 'required|numeric',
        ]);

        $dz = Dropzone::find($request->get('inputDz'));
        if ($dz==null) {
            return redirect()->back();
        }

        $dateStarts = Carbon::parse($request->get('inputDateStarts'));
        $dateEnds = Carbon::parse($request->get('inputDateEnds'));
        $hour = Carbon::parse($request->get('inputHour'));
        $places = $request->get('inputPlaces');

        $max = $dateStarts->diffInDays($dateEnds);

        for ($i = 0; $i<=$max; $i++) {
            $s = $this->isExceptionDateHour($dateStarts, $hour, $places);
            if ($s==null) {
                $snew = new Exception();
                $snew->hour = $hour->format('H:i:s');
                $snew->description = $dz->description;
                $snew->date = $dateStarts;
                $snew->capacity = $places;
                $snew->is_enabled = true;
                $snew->save();

                $dz->exceptions()->attach($snew);
            } else {
                if ($dz->exceptions()->where('id', $s->id)->first()!=null) {
                    // Do Something?
                } else {
                    $dz->exceptions()->attach($s);
                }
            }
            $dateStarts->addDay();
        }


        Session::flash('alert-success', 'Schedules for Drop Zone '.$dz->name.' Updated Successfully!');
        return redirect()->back();
    }

    public function isScheduleDayHour($day, $hour, $capacity)
    {
        if ($day!=null and $hour!=null) {
            $s = Schedule::where('day_week', $day)->where('hour', $hour)->where('capacity', $capacity)->first();
            if ($s==null) {
                return null;
            }
            return $s;
        }
    }

    public function isExceptionDateHour($date, $hour, $capacity)
    {
        if ($date!=null and $hour!=null and $capacity!=null) {
            $e = Exception::where('date', $date)->where('hour', $hour)->where('capacity', $capacity)->first();
            if ($e==null) {
                return null;
            }
            return $e;
        }
    }

    public function getScheduleDayHour($day, $hour, $capacity)
    {
        if ($day!=null and $hour!=null and $capacity!=null) {
            $s = Schedule::where('day_week', $day)->where('hour', $hour)->where('capacity', $capacity)->first();
            return $s;
        }
        return null;
    }

    public function setOrganizerData()
    {
        $string = '';
        Booking::chunk(100, function ($bookings) use ($string) {
            foreach ($bookings as $b) {
                $string .= $b->code;
                $leader = $b->getLeader();
                if ($leader!=null) {
                    $b->org_name = $leader->first_name.' '.$leader->last_name;
                    $b->org_email = $leader->email;
                    $b->org_phone = $leader->phone;
                }
                $b->update();
            }
        });

        Session::flash('alert-danger', 'ORGANIZER DATA UPDATED!');
        return redirect()->back();
    }

    /*
     * Check Divers
     */
    public function checkDiverMain()
    {
        $dz = Dropzone::find(1);
        $divers = Booking::where('jump_date', '2030-05-07')
                    ->where('budget', 'DIVER')
                    ->orWhere('budget', 'STAFF')
                    ->get();

        return view('pages/admin/checkDivers/main')
        ->with('dz', $dz)
        ->with('bookings', $divers);
    }

    public function checkDiverInfo(Request $request, $code)
    {
        $b = Booking::where('code', $code)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'No Such Diver');
            return redirect()->back();
        }

        return view('pages/admin/checkDivers/info')
                    ->with('b', $b);
    }

    public function checkDiverAdd(Request $request, $code)
    {
        $b = Booking::where('code', $code)->first();
        if ($b == null && ($b->budget == 'STAFF' || $b->budget == 'DIVER')) {
            Session::flash('alert-danger', 'No Such Diver');
            return redirect()->back();
        }

        $p = new Payment();
        $p->booking_id = $b->id;
        $p->created_at = Carbon::now();
        $p->transaction_string = $request->get('reference');
        $p->type = 'INVITACION';
        $p->concept = 'Promo INVITA AMIGOS';
        $p->amount = 400;
        $p->currency = 'MXN';
        $p->is_verified = true;
        $p->save();
        
        Session::flash('alert-success', 'Ticket Added To Diver');
        return redirect()->back();
    }

    public function checkDiverRemove(Request $request, $code)
    {
        $b = Booking::where('code', $code)->first();
        if ($b == null && ($b->budget == 'STAFF' || $b->budget == 'DIVER')) {
            Session::flash('alert-danger', 'No Such Diver');
            return redirect()->back();
        }

        $p = Payment::find($request->get('invite'));

        if ($p!=null) {
            $p->type = 'REDENCION';
            $p->concept = 'REDENCION Promo INVITA AMIGOS';

            $p->update();
            Session::flash('alert-success', 'Ticket Redemeed');
            return redirect()->back();
        } else {
            Session::flash('alert-danger', 'Error');
            return redirect()->back();
        }
        Session::flash('alert-success', 'Ticket Redemeed');
        return redirect()->back();
    }

    public function reSendSJMail(Request $request, $code)
    {
        
        $secondJump = Booking::where('code', $code)->first();
        if ($secondJump == null && ($secondJump->budget == 'STAFF' || $secondJump->budget == 'DIVER')) {
            Session::flash('alert-danger', 'No Such Diver');
            return redirect()->back();
        }

        $subject = 'Registro de '.$secondJump->org_name.' en '.$secondJump->dropzone->name;

        Mail::send(
            'mail/associate_notification',
            array('b' => $secondJump),
            function ($m) use ($secondJump, $subject) {
                $m->to($secondJump->org_email, $secondJump->org_name)
                ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                ->subject($subject);
            }
        );

        Session::flash('alert-success', 'Email Re-Sent to '.$secondJump->org_name);
        return redirect()->back();
    }


    /*
     * Download File Users
     */
    public function downloadFilesDate($iDz, $date)
    {
        if (!$iDz) {
            return redirect()->route('home');
        }
        if (!$date) {
            return redirect()->route('home');
        }

        $dropzone = Dropzone::find($iDz);
        if ($dropzone==null) {
            return redirect()->route('home');
        }

        $myDate = Carbon::parse($date);
        $bookings = $dropzone->bookings()->where('jump_date', $myDate)->orderBy('jump_time')->get();

        return view('pages/admin/bookings/byDate')
            ->with('dz', $dropzone)
            ->with('bookings', $bookings)
            ->with('date', $date);
    }

    /*
     * Frequent Client Main
     */
    public function checkFrequentMain()
    {
        $divers = Booking::where('jump_date', '2030-05-07')
            ->where('budget', 'FREQUENT')
            ->get();

        return view('pages/admin/checkFrequents/main')
            ->with('bookings', $divers);
    }
}
