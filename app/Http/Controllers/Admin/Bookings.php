<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Customer;
use App\Dropzone;
use App\Jump;
use App\Offer;
use App\Payment;
use App\Schedule;
//use App\SmsService;
use App\User;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Goodby\CSV\Export\Standard\CsvFileObject;
use Goodby\CSV\Export\Standard\Exporter;
use Goodby\CSV\Export\Standard\ExporterConfig;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

const BOOK = 'pages/admin/bookings/';

class Bookings extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(BOOK.'index')->with('bookings', Booking::all());
    }

    public function myIndex()
    {

        return redirect()->route('bookings.index.date', ['from'=>Carbon::now()->format('Y-m-d'), 'to'=>Carbon::now()->addMonth()->format('Y-m-d')]);
    }

    public function myIndexDate(Request $request, $from = null, $to = null)
    {

        $currUserId = Sentinel::getUser()->id;
        $actualDate = Carbon::now("America/Mexico_City");

        $from_date = null;
        $to_date = null;

        if ($from == null || $to == null) {
            $from_date = $actualDate;
            $to_date = $actualDate->addMonth();
        } else {
            $from_date = Carbon::parse($from);
            $to_date = Carbon::parse($to);
        }

        $bookings = Booking::where('seller_id', $currUserId)
                        ->where('jump_date', '>=', $from)
                        ->where('jump_date', '<=', $to)
                        ->get();

        return view(BOOK.'myIndex')
            ->with('bookings', $bookings)
            ->with('date', $actualDate)
            ->with('from', $from_date->format('Y-m-d'))
            ->with('to', $to_date->format('Y-m-d'));
    }

    public function myIndexUnconfirmedDate(Request $request)
    {

        $actualDate = Carbon::now("America/Mexico_City");

        $bookings = Booking::where('jump_date', '>=', Carbon::now()->format('Y-m-d'))
            ->where('is_confirmed', 0)
            ->get();

        return view(BOOK.'unconfirmed')
            ->with('bookings', $bookings)
            ->with('date', $actualDate);
    }

    public function getAllBookings()
    {

        $bookings = Booking::orderBy('jump_date')
                        ->orderBy('jump_time')
                        ->get();

        return response()->json($bookings);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dzs = array();
        foreach (Dropzone::all() as $dz) {
            $dzs[$dz->id] = $dz->name;
            //array_push($dzs,[$dz->id => $dz->name]);
        }
        return view(BOOK.'create')
            ->with('dzs', $dzs);
    }

    public function createData(Request $request)
    {
        $days = array('MONDAY','TUESDAY','WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY', 'SUNDAY');
        $dz = Dropzone::find($request->get('dropzone'));
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Could not Find Dropzone');
            return redirect()->back();
        }
        $qty = $request->get('people');
        $jump_date = Carbon::parse($request->get('jump_date'));
        $jump_day = $days[$jump_date->dayOfWeek-1];

        $this->validate($request, [
            'people' => 'required|numeric|min:1'
        ]);

        return view(BOOK.'createData')
            ->with('dz', $dz)
            ->with('js', $dz->jumps)
            ->with('ss', $dz->schedules()->where('day_week', $jump_day)->get())
            ->with('jd', $jump_date)
            ->with('qty', $qty);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createData2(Request $request)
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
        $b->is_confirmed = 0;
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
            $c->email = ($request->get('email'.$i)==null)? 'Email #'.$i : $request->get('email'.$i);
            $c->phone = ($request->get('phone'.$i)==null)? 'Phone #'.$i : $request->get('phone'.$i);
            $c->phone_work = ($request->get('phone_work'.$i)==null)? 'Phone Work #'.$i : $request->get('phone_work'.$i);
            $c->phone_mobile = ($request->get('phone_mobile'.$i)==null)? 'Phone Mobile #'.$i : $request->get('phone_mobile'.$i);

            if ($request->get('is_leader') == $i) {
                $leader = true;
                $b->org_name = $c->first_name.' '.$c->last_name;
                $b->org_email = $c->email;
                $b->org_phone = $c->phone;
                $b->update();
            } else {
                $leader = false;
            }

            $has_price = $jump->office_price;
            $idPromo = $request->get('offer'.$i);
            $clave_promo = 0;
            $form_price = $request->get('price'.$i);

            //////////////////

            if ($idPromo!="0") {
                $offer = Offer::find($idPromo);
                if ($offer==null) {
                    return redirect()->back();
                }
                $clave_promo = $offer->id;
                $has_price = $offer->price;
            }

            if ($has_price!=intval($form_price) and intval($form_price)!=$jump->desired_price) {
                $has_price=$form_price;
            }

            //////////////////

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
                    function ($m) use ($b, $cl, $subject, $file) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($file[0], ['as' => $file[1], 'mime' => $file[2]])
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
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
                    function ($m) use ($b, $cl, $subject, $files) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]])
                            ->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]])
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            case 3:
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            default:
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
        }

        //$smsMessage = "Tu cita para saltar en {$dz->name} con fecha {$b->jump_date->format('d-m-Y')} a las {$jump_time->toTimeString()} ha sido registrada. Ve los detalles en: https://skydivecuautla.com/mi-reserva/{$b->code}";
        //$mobile_phone = SmsService::formatMobilePhone($b->org_phone);
        //SmsService::sendSms($smsMessage, $mobile_phone);

        Session::flash('alert-success', 'Booking #'.$b->code.' Successfully Created');
        return redirect()->route('dz', [$dz->id]);
    }

    public function newBooking($d, $h, $date)
    {
        $dz=Dropzone::find($d);
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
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

        return view(BOOK.'create/stepOne')
            ->with('dz', $dz)
            ->with('sc', $sc)
            ->with('date', $date)
            ;
    }

    public function newBookingTwo(Request $request, $d, $h, $date)
    {
        $dz=Dropzone::find($d);
        if ($dz==null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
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
        Log::info('Sentinel - inRole: '.Sentinel::inRole('admin'));
        if ($people==null || ($people>$sc->capacity-$pax and ( !Sentinel::inRole('admin') and !Sentinel::inRole('moderator') ) )) {
            Session::flash('alert-danger', 'Error. Schedule Full!');
            return redirect()->back();
        }

        return view(BOOK.'create/stepTwo')
            ->with('dz', $dz)
            ->with('js', $dz->jumps)
            ->with('ss', $sc)
            ->with('jd', $jump_date)
            ->with('qty', $people);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return 'Store!';
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return 'Show!';
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function info($id)
    {
        $booking = Booking::find($id);
        if ($booking==null) {
        }
    
        return view(BOOK.'info')->with('b', $booking);
    }

    public function edit($id)
    {
        $booking = Booking::find($id);
        if ($booking==null) {
            Session::flash('alert-warning', 'Error. Dropzone not Found');
            return redirect()->back();
        }

        if (!$booking->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return  redirect()->route('bookings.info', ['bookings'=>$id]);
        }

        return view(BOOK.'edit')->with('b', $booking);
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
        return 'Update PUT';
    }

    public function payments($id)
    {
        $b = Booking::find($id);
        if ($b==null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect()-back();
        }
        if (!Sentinel::inRole('payment-access')) {
            Session::flash('alert-warning', 'Unauthorized Access');
            return redirect()->back();
        }
        if (!$b->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return redirect()->back();
        }

        return view(BOOK.'payment')->with('b', $b);
    }

    public function paymentsDo(Request $request, $id)
    {
        $b = Booking::find($id);
        if ($b==null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect()->back();
        }
        if (!Sentinel::inRole('payment-access')) {
            Session::flash('alert-warning', 'Unauthorized Access');
            return redirect()->back();
        }
        if (!$b->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return redirect()->back();
        }

        $this->validate($request, [
            'date' => 'required',
            'method' => 'required',
            'amount' => 'required',
            'reference' => 'required',
            'description' => 'required',
            'currency' => 'required',
        ]);

        $p = new Payment();
        $p->booking_id = $b->id;
        $p->type = $request->get('method');
        $p->created_at = Carbon::parse($request->get('date'));
        $p->transaction_string = $request->get('reference');
        $p->concept = $request->get('description');
        $p->amount = $request->get('amount');
        $p->currency = $request->get('currency');
        $p->is_verified = true;
        $p->user_id = Sentinel::getUser()->id;

        $p->save();
        $this->checkConfirmationStatus($b);

        return redirect()->back();
    }

    public function paymentDoMercadoPago(Request $request, $id, $idP)
    {
        $b = Booking::find($id);
        if ($b==null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect()-back();
        }
        if (!$b->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return redirect()->back();
        }

        $payment = Payment::find($idP);
        if ($payment==null) {
            Session::flash('alert-danger', 'Payment Not Found');
            return redirect()-back();
        }
        $payment->is_conciliated = true;
        $payment->is_conciliated_by = Sentinel::getUser()->id;
        $payment->save();

        $this->validate($request, [
            'date' => 'required',
            'method' => 'required',
            'amount' => 'required',
            'reference' => 'required',
            'description' => 'required',
            'currency' => 'required',
        ]);

        $p = new Payment();
        $p->booking_id = $b->id;
        $p->type = $request->get('method');
        $p->created_at = Carbon::parse($request->get('date'));
        $p->transaction_string = $request->get('reference');
        $p->concept = $request->get('description');
        $p->amount = $request->get('amount');
        $p->currency = $request->get('currency');
        $p->is_verified = true;
        $p->user_id = Sentinel::getUser()->id;

        $p->save();

        /*
         * SENDING CONFIRMATION EMAIL
         */
        Mail::send(
            'mail/mail_success_approved',
            array('b' => $b,'ps'=>$b->getPayments()),
            function ($m) use ($b) {
                $m->to($b->org_email, $b->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->name);
            }
        );

        /*
         * ADD INBOOKING REFERRALS
         */
        if ($b->promo_id==$b->dropzone->getPromoActive()->id) {
            if ($b->customers()->count()>1) {
                foreach ($b->customers as $c) {
                    if ($c->pivot->is_leader==false) {
                        $cpay = new Payment();
                        $cpay->booking_id = $b->id;
                        $cpay->created_at = Carbon::now();
                        $cpay->transaction_string = $c->FullName();
                        $cpay->concept = 'Promo INVITA AMIGOS';
                        $cpay->type = 'INVITACION';
                        $cpay->amount = $b->promotion->promo_amount;
                        $cpay->currency = 'MXN';
                        $cpay->is_verified = true;
                        $cpay->save();
                    }
                }
            }
        }
        /*
         * ADD PARENT BOOKING REFERRAL BENEFIT
         */
        if ($b->getParentBooking()!=null) {
            $referral = $b->getParentBooking();
            if ($referral!=null) {
                $p = new Payment();
                $p->booking_id = $referral->id;
                $p->created_at = Carbon::now();
                $p->transaction_string = $b->org_name;
                $p->concept = 'Promo INVITA AMIGOS';

                $p->type = 'INVITACION';
                $p->amount = $b->promotion->promo_amount;
                $p->currency = 'MXN';
                $p->is_verified = true;
                $p->save();

                Mail::send(
                    'mail/referral_addition',
                    array('b' => $b,'ref' => $referral),
                    function ($m) use ($b, $referral) {
                        $m->to($referral->org_email, $referral->org_name)
                            ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                            ->subject(''.$b->org_name.' ha aceptado tu Invitación en '.$b->dropzone->name);
                    }
                );
            }
        }
        $this->checkConfirmationStatus($b);
        Session::flash('alert-info', 'Payment ADDED & PROCESSED for #'.$b->code.'!');
        return redirect()->back();
    }

    public function paymentsDelete($idB, $idP)
    {
        $b = Booking::find($idB);
        if ($b==null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect()->back();
        }
        if (!$b->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return redirect()->back();
        }
        $p = Payment::find($idP);
        if ($p==null) {
            Session::flash('alert-danger', 'Payment Not Found');
            return redirect()->back();
        }

        if (!Sentinel::inRole('admin')) {
            if (Sentinel::getUser()->id!=$p->user_id) {
                Session::flash('alert-danger', 'Permission denied!');
                return redirect()->back();
            } else {
                $p->delete();
                $this->checkConfirmationStatus($b);

                Session::flash('alert-success', 'Payment Deleted Successfully');
                return redirect()->back();
            }
        } else {
            $p->delete();
            $this->checkConfirmationStatus($b);

            Session::flash('alert-success', 'Payment Deleted Successfully');
            return redirect()->back();
        }
    }

    public function onConfirmChange(Request $request, $idB)
    {
        $b = Booking::find($idB);
        if ($b==null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect()-back();
        }


        $b->is_confirmed= $request->get('status');
        $b->update();

        Session::flash('alert-success', 'Confirmation Status Changed Successfully');
        return redirect()->back();
    }

    public function checkConfirmationStatus($b)
    {
        if ($b->getPaymentsTotal()>=$b->getDepositTotal()) {
            $b->is_confirmed=3;
        } else {
            if ($b->getPaymentsTotal()>=($b->getDepositTotal()/2)) {
                $b->is_confirmed=2;
            } else {
                if ($b->getPaymentsTotal()>0) {
                    $b->is_confirmed=1;
                } else {
                    $b->is_confirmed=0;
                }
            }
        }
        $b->save();
    }

    public function paymentsSendMail(Request $request, $id)
    {
        $b = Booking::find($id);
        if ($b == null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect() - back();
        }

        if (!$b->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return redirect()->back();
        }

        $dropzone = Dropzone::find($b->dropzone_id);

        $cl = $b->getLeader();
        $p = $b->getPayments();
        $jump = $b->getJump();

        $template = $jump->template_mail . "/2-payment";
        $subject = 'Confirmación de ' . $b->org_name . ' en ' . $b->dropzone->name;

        Log::info("The Dropzone is: " . $b->dropzone_id);
        switch ($b->dropzone_id) {
            case 1:
                $file = [
                    "pdf/SKYDIVE_CUAUTLA-min.pdf",
                    "Skydive_Cuautla.pdf",
                    "application/pdf"
                ];

                Log::info(implode(" ", $file));
                Mail::send(
                    $template,
                    array('b' => $b, 'ps' => $p),
                    function ($m) use ($b, $cl, $subject, $file) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($file[0], ['as' => $file[1], 'mime' => $file[2]])
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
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
                    array('b' => $b, 'ps' => $p),
                    function ($m) use ($b, $cl, $subject, $files) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]])
                            ->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]])
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            case 3:
                Mail::send(
                    $template,
                    array('b' => $b, 'ps' => $p),
                    function ($m) use ($b, $cl, $subject) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            default:
                Mail::send(
                    $template,
                    array('b' => $b, 'ps' => $p),
                    function ($m) use ($b, $cl, $subject) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
        }
        /*
        Mail::send($b->getJump()->template_mail.'/2-payment',
            array('b' => $b,'ps'=>$p),
            function ($m) use($b, $cl) {
                $m->to($b->org_email,$b->org_name)
                    ->subject('Confirmacion de Reserva para '.$b->org_name)
                    ->bcc($b->seller->email)
                    ->bcc(Sentinel::getUser()->email)
                    ->from($b->seller->email,'Reservaciones Skydive Cuautla');
            });*/

        /*f($request->get('sms-confirmation')!=null){
            $smsMessage = "El pago para tu Salto Tandem en {$dropzone->name} ha sido confirmado. Ve los detalles en: https://skydivecuautla.com/mi-reserva/{$b->code}";
            $mobile_phone = SmsService::formatMobilePhone($b->org_phone);
            SmsService::sendSms($smsMessage, $mobile_phone);
        }*/

        Session::flash('alert-success', 'Email Sent Successfully!');
        return redirect()->route('bookings.info', [$b->id]);
    }

    public function resendMail(Request $request, $id)
    {
        $b = Booking::find($id);
        if ($b == null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect() - back();
        }

        if (!$b->canBeModified()) {
            Session::flash('alert-warning', 'Error. Can\'t be modified');
            return redirect()->back();
        }

        $cl = $b->getLeader();

        $jump = $b->getJump();

        $template = $jump->template_mail . "/1-reservation";
        $subject = 'Reserva de ' . $b->org_name;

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
                    function ($m) use ($b, $cl, $subject, $file) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($file[0], ['as' => $file[1], 'mime' => $file[2]])
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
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
                    function ($m) use ($b, $cl, $subject, $files) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]])
                            ->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]])
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            case 3:
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
                break;
            default:
                Mail::send(
                    $template,
                    array('b' => $b),
                    function ($m) use ($b, $cl, $subject) {
                        $m->to($b->org_email, $cl->org_name)
                            ->subject($subject)
                            ->bcc(Sentinel::getUser()->email)
                            ->from(Sentinel::getUser()->email, 'Reservaciones ' . $b->dropzone->name);
                    }
                );
        }

        /*
        Mail::send($jump->template_mail.'/1-reservation',
            array('b' => $b),
            function ($m) use($b, $cl) {
                $m->to($b->org_email,$b->org_name)
                    ->subject('Reserva de '.$b->org_name)
                    ->bcc($b->seller->email)
                    ->bcc(Sentinel::getUser()->email)
                    ->from($b->seller->email,'Reservaciones '.$b->dropzone->name);
            });*/

        Session::flash('alert-success', 'Email Sent Successfully!');
        return redirect()->route('bookings.info', [$b->id]);
    }

    public function certify(Request $request, $id)
    {
        $b = Booking::find($id);
        if ($b == null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect() - back();
        }
        $b->is_confirmed = 3;
        $b->update();
        return redirect()->back();
    }

    public function changeCustomerDetails(Request $request, $bId, $cId)
    {
        $b = Booking::find($bId);
        $c = $b->customers()->where('customer_id', $cId)->get()->last();

        if ($b == null || $c == null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect() - back();
        }

        $price = 0;
        $idPromo = $request->get('clave_promo');

        $priceOverPromo = false;
        if ($idPromo == $c->pivot->clave_promo) {
            $priceOverPromo = true;
        }

        if ($priceOverPromo) {
            $price = $request->get('has_price');
        } else {
            if ($idPromo != null) {
                $promo = Offer::find($idPromo);
                if ($promo == null and $idPromo != 0) {
                    Session::flash('alert-danger', 'Booking or Customer Not Found');
                    return redirect() - back();
                }

                if ($idPromo == 0) {
                    $price = $b->getJump()->regular_price;
                } else {
                    $price = $promo->price;
                }
            }
        }

        $c->first_name = ($request->get('first_name') == $c->first_name) ? $c->first_name : $request->get('first_name');
        $c->last_name = ($request->get('last_name') == $c->first_name) ? $c->last_name : $request->get('last_name');
        $c->email = ($request->get('email') == $c->email) ? $c->email : $request->get('email');
        $c->phone = ($request->get('phone') == $c->phone) ? $c->phone : $request->get('phone');
        $c->pivot->clave_promo = $idPromo;
        $c->pivot->clave_budget = ($request->get('clave_budget') == $c->pivot->clave_budget) ? $c->pivot->clave_budget : $request->get('clave_budget');
        $c->pivot->has_price = $price;
        $c->update();
        $c->pivot->update();
        Session::flash('alert-success', 'Updated Successfully!');
        return redirect()->back();
    }

    public function changeBookingDetails(Request $request)
    {
    }

    public function changeCustomerPrice(Request $request)
    {
    }

    public function changeCustomerDeposit(Request $request)
    {
    }

    public function addCustomer($idB)
    {
        $b = Booking::find($idB);
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Booking not found!');
            return redirect()->back();
        }

        $i = $b->customers->count() + 1;

        $c = new Customer();
        $c->first_name = 'First name #' . $i;
        $c->last_name = 'Last name #' . $i;
        $c->identification = '';
        $c->email = '';
        $c->phone = '';
        $c->phone_work = '';
        $c->phone_mobile = '';

        $j = Jump::find($b->getLeader()->pivot->jump_id);
        $b->customers()->save(
            $c,
            [
                'jump_id' => $j->id,
                'multimedia_id' => null,
                'is_leader' => false,
                'has_jumped' => false,
                'has_deposit' => 0,
                'has_price' => $j->office_price,
                'clave_promo' => 0,
                'clave_budget' => 'NORMAL'
            ]
        );

        Session::flash('alert-success', 'Success. Customer Added!');
        return redirect()->back();
    }

    public function subCustomer($idB, $idC)
    {
        if (!Sentinel::inRole('admin') && !Sentinel::inRole('moderator')) {
            Session::flash('alert-warning', 'You Do NOT have Permissions!');
            return redirect()->back();
        }

        $b = Booking::find($idB);

        if ($b == null) {
            Session::flash('alert-danger', 'Error. Booking not found!');
            return redirect()->back();
        }

        $c = null;

        foreach ($b->customers as $cus) {
            if ($cus->id == $idC) {
                $c = $cus;
            }
        }

        if ($c == null) {
            Session::flash('alert-danger', 'Error. Customer not found!');
            return redirect()->back();
        }

        if ($b->customers->count() >= 1 && $c->pivot->is_leader == true) {
            Session::flash('alert-danger', 'Error. Can\'t delete Leader, Only by Deleting Booking');
            return redirect()->back();
        }

        $b->customers()->detach($c);
        $c->delete();
        Session::flash('alert-success', 'Success. Customer Deleted');
        return redirect()->back();
    }

    public function change(Request $request)
    {
    }

    public function changeBudget(Request $request, $bId)
    {
        $booking = Booking::find($bId);
        if ($booking == null) {
            Session::flash('alert-warning', 'Error. Dropzone not Found');
            return redirect()->back();
        }
        foreach ($booking->customers as $c) {
            $c->pivot->clave_budget = $request->get('budget');
            $c->update();
            $c->pivot->update();
        }
        $booking->budget = $request->get('budget');
        $booking->update();
        Session::flash('alert-success', 'Budget Type Updated!');
        return redirect()->back();
    }

    public function changePromo(Request $request, $bId)
    {
        $booking = Booking::find($bId);
        if ($booking == null) {
            Session::flash('alert-warning', 'Error. Dropzone not Found');
            return redirect()->back();
        }
        foreach ($booking->customers as $c) {
            $c->pivot->clave_promo = $request->get('promo');
            $c->update();
            $c->pivot->update();
        }
        Session::flash('alert-success', 'Promo Updated for All Customers Type Updated!');
        return redirect()->back();
    }

    public function changeComments(Request $request, $bId)
    {
        $booking = Booking::find($bId);
        if ($booking == null) {
            Session::flash('alert-warning', 'Error. Dropzone not Found');
            return redirect()->back();
        }

        $c = $request->get('comments');

        if ($booking->comments != $c) {
            $booking->comments = $c;
            $booking->update();
            Session::flash('alert-success', 'Budget Type Updated!');
            return redirect()->back();
        }

        Session::flash('alert-warning', 'Nothing to commit!');
        return redirect()->back();
    }

    public function changeDropzone(Request $request, $bId)
    {
        $booking = Booking::find($bId);
        if ($booking == null) {
            Session::flash('alert-warning', 'Error. Booking not Found');
            return redirect()->back();
        }

        $dzId = $request->get('dz');
        if ($dzId == $booking->dropzone->id) {
            return redirect()->back();
        }

        $dz = Dropzone::find($dzId);
        if ($dz == null) {
            Session::flash('alert-warning', 'Error. Dropzone not Found');
            return redirect()->back();
        }

        $booking->dropzone_id = $dz->id;
        $booking->update();

        Session::flash('alert-success', 'Dropzone Changed Successfully!');
        return redirect()->back();
    }

    public function changeJumpType(Request $request, $bId)
    {
        $booking = Booking::find($bId);
        if ($booking == null) {
            Session::flash('alert-warning', 'Error. Booking not Found');
            return redirect()->back();
        }

        $jumpId = $request->get('jump');
        if ($jumpId == $booking->getJump()->id) {
            return redirect()->back();
        }

        $jump = $booking->dropzone->jumps()->where('id', $jumpId)->first();
        if ($jump == null) {
            Session::flash('alert-warning', 'Error. Jump not Found');
            return redirect()->back();
        }

        foreach ($booking->customers as $c) {
            $c->pivot->jump_id = $jump->id;
            $c->pivot->has_price = $jump->desired_price;

            if ($c->pivot->clave_promo != "0" and $c->pivot->clave_promo != null) {
                $promo = Offer::find($c->pivot->clave_promo);
                if ($promo != null) {
                    $c->has_price = $promo->price;
                }
            }
            $c->pivot->update();
        }

        Session::flash('alert-success', 'Jump Changed Successfully!');
        return redirect()->back();
    }

    public function sendReminder($idDz, $d)
    {
        $dropzone = Dropzone::find($idDz);
        if ($dropzone == null) {
            Session::flash('alert-danger', 'Error. Booking not found!');
            return redirect()->route('bookings.view.date', [$idDz, $d]);
        }

        $date = Carbon::parse($d);

        $bookings = Booking::where('dropzone_id', $idDz)
            ->where('jump_date', $date->format('Y-m-d'))
            ->where('is_confirmed', 0)
            ->where('is_pending', false)
            ->get();

        if ($bookings->count() > 0) {
            foreach ($bookings as $b) {
                $cl = $b->getLeader();

                Mail::send(
                    'mail/booking_reminder',
                    array('b' => $b),
                    function ($m) use ($b, $cl) {
                        $m->to($b->org_email, $b->org_name)
                            ->subject('Reserva de ' . $b->org_name)
                            ->bcc($b->seller->email)
                            ->bcc(Sentinel::getUser()->email)
                            ->from($b->seller->email, 'Recordatorio de Pago ' . $b->dropzone->name);
                    }
                );
            }
        }

        Session::flash('alert-info', 'Email reminder sent successfully!');
        return redirect()->route('bookings.view.date', [$idDz, $date->format('Y-m-d')]);
    }

    public function sendSmsReminder($idDz, $d)
    {
        $dropzone = Dropzone::find($idDz);
        if ($dropzone == null) {
            Session::flash('alert-danger', 'Error. Booking not found!');
            return redirect()->route('bookings.view.date', [$idDz, $d]);
        }

        $date = Carbon::parse($d);

        $bookings = Booking::where('dropzone_id', $idDz)
            ->where('jump_date', $date->format('Y-m-d'))
            ->where('is_confirmed', 0)
            ->where('is_pending', false)
            ->get();

        if ($bookings->count() > 0) {
            foreach ($bookings as $b) {
                $jump_time = Carbon::parse($b->jump_time);
                //$smsMessage = "Te recordamos realizar el pago por \${$b->getDepositTotal()} correspondiente a tu reserva en {$dropzone->name} con fecha  {$b->jump_date->format('d-m-Y')} a las {$jump_time->toTimeString()}.";
                //$mobile_phone = SmsService::formatMobilePhone($b->org_phone);
                //SmsService::sendSms($smsMessage, $mobile_phone);
            }
        }

        Session::flash('alert-info', 'SMS reminder sent successfully!');
        return redirect()->route('bookings.view.date', [$idDz, $date->format('Y-m-d')]);
    }

    public function changeOrganizer(Request $request, $bId)
    {
        $booking = Booking::find($bId);
        if ($booking == null) {
            Session::flash('alert-warning', 'Error. Dropzone not Found');
            return redirect()->back();
        }

        if ($request->get('org_name') == null || $request->get('org_email') == null || $request->get('org_phone') == null) {
            Session::flash('alert-warning', 'Error. No Data');
            return redirect()->route('bookings.edit', [$bId]);
        }

        $booking->org_name = ($request->get('org_name') != $booking->org_name) ? $request->get('org_name') : $booking->org_name;
        $booking->org_email = ($request->get('org_email') != $booking->org_email) ? $request->get('org_email') : $booking->org_email;
        $booking->org_phone = ($request->get('org_phone') != $booking->org_phone) ? $request->get('org_phone') : $booking->org_phone;

        $booking->update();

        Session::flash('alert-success', 'Changes made successfully!');
        return redirect()->back();
    }

    public function changeSchedule($bId)
    {
        if (!Sentinel::inRole('admin') && !Sentinel::inRole('moderator')) {
            Session::flash('alert-warning', 'You Do NOT have Permissions!');
            return redirect()->back();
        }

        $b = Booking::find($bId);
        if ($b == null) {
            Session::flash('alert-warning', 'Error. Booking Does Not Exist!');
            return redirect()->back();
        }

        return view(BOOK . 'changeSchedule')->with('b', $b);
    }

    public function changeScheduleDo(Request $request, $bId)
    {
        if (!Sentinel::inRole('admin') && !Sentinel::inRole('moderator')) {
            Session::flash('alert-warning', 'You Do NOT have Permissions!');
            return redirect()->back();
        }

        $b = Booking::find($bId);
        if ($b == null) {
            Session::flash('alert-warning', 'Error. Booking Does Not Exist!');
            return redirect()->back();
        }


        if ($request->get('schedule') == null or $request->get('date') == null) {
            Session::flash('alert-warning', 'You must chose date & time');
            return redirect()->back();
        }

        $newDate = Carbon::parse($request->get('date'));

        if ($b->jump_date->lt(Carbon::now()) == true && Sentinel::inRole('admin') == false) {
            Session::flash('alert-warning', 'You do not have permissions to change past bookings');
            return redirect()->back();
        }

        if ($request->get('exception') != null) {
            $schedule = $b->dropzone->exceptions()->where('exception_id', $request->get('schedule'))->first();
            if ($schedule == null) {
                Session::flash('alert-warning', 'Exception Does Not Exist');
                return redirect()->back();
            }
        } else {
            $schedule = $b->dropzone->schedules()->where('schedule_id', $request->get('schedule'))->first();
            if ($schedule == null) {
                Session::flash('alert-warning', 'Schedule Does Not Exist');
                return redirect()->back();
            }
        }

        $b->jump_date = ($b->jump_date != $newDate) ? $newDate : $b->jump_date;
        $b->jump_time = ($b->jump_time != $schedule->hour) ? $schedule->hour : $b->jump_time;

        if ($b->is_pending == true and $b->budget == 'SS') {
            $b->seller_id = Sentinel::getUser()->id;
        }

        $b->is_pending = false;
        $b->update();


        Session::flash('alert-info', 'Booking rescheduled Succesfully');
        return redirect()->route('bookings.edit', [$b->id]);
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $b = Booking::find($id);
        $isSuperUser = Sentinel::getUser()->inRole('super-admin');

        if ($b == null) {
            Session::flash('alert-warning', 'Error. Booking Does Not Exist!');
            return redirect()->back();
        }

        if ($b->canBeModified() == false) {
            Session::flash('alert-warning', 'Can\'t be Destroyed!');
            return redirect()->back();
        }

        if ($b->payments->count() > 0 && !$isSuperUser) {
            Session::flash('alert-warning', 'Can\'t Delete Booking with Payments ');
            return redirect()->back();
        }

        $now = Carbon::now();
        $date = $b->jump_date;
        if ($now->gt($date)) {
            Session::flash('alert-warning', 'Error. Can Not Delete Past Bookings!');
            return redirect()->back();
        }

        $b->payments()->delete();
        $b->delete();
        Session::flash('alert-success', 'Booking deleted Successfully!');
        return redirect()->back();
    }

    /**
     * SECOND JUMP METHODS
     */

    public function viewPending()
    {

        //$bookings = Booking::where('is_pending',true)->orderBy('jump_time')->get();
        $bookings = DB::table('booking')->where('is_pending', true)->orderBy('jump_time')->get();

        return view('pages/admin/bookings/byPending')
            ->with('bookings', $bookings);
    }

    public function viewPendingByDate($from = null, $to = null)
    {
        if ($from == null || $to == null) {
            $from = Carbon::now()->subMonth();
            $to = Carbon::now();
        } else {
            $from = Carbon::parse($from);
            $to = Carbon::parse($to);
        }

        $bookings = Booking::where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
            ->where('budget', 'SS')
            ->orderBy('created_at', 'ASC')
            ->get();

        return view(BOOK . 'byPendingDate')
            ->with('bookings', $bookings)
            ->with('date', Carbon::now()->format('Y-m-d'))
            ->with('from', $from->format('Y-m-d'))
            ->with('to', $to->format('Y-m-d'));
    }

    public function createSecondJump()
    {
        return view('pages/admin/secondJump/form');
    }

    public function createSecondJumpDo(Request $request)
    {

        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'dropzone' => 'required',
            'phone' => 'required',
        ]);

        $dz = Dropzone::find($request->get('dropzone'));
        if ($dz == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->back();
        }

        $jump = $dz->jumps()->first();
        if ($jump == null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->back();
        }

        $jump_date = Carbon::now('America/Mexico_City')->addYear();
        $jump_time = '08:00:00';

        // INICIO New Booking
        $b = new Booking();
        $b->code = 'SS-' . str_random(5);
        $b->jump_date = $jump_date;
        $b->jump_time = $jump_time;
        $b->budget = 'SS';
        $b->follow_date = $jump_date->addWeek();
        $b->comments = 'N/A';
        $b->is_confirmed = 3; // Crear usuario onlinebooking
        $b->seller_id = Sentinel::getUser()->id;
        if ($dz->getPromoActive() != null) {
            $b->promo_id = $dz->getPromoActive()->id;
        }

        $b->is_pending = true;

        $b->org_name = $request->get('first_name') . ' ' . $request->get('last_name');
        $b->org_email = $request->get('email');
        $b->org_phone = $request->get('phone');

        $dz->bookings()->save($b);

        $c = new Customer();
        $c->first_name = $request->get('first_name');
        $c->last_name = $request->get('last_name');
        $c->email = $request->get('email');
        $c->phone = $request->get('phone');
        $c->phone_work = '123' . str_random(4);
        $c->phone_mobile = '123' . str_random(4);
        $b->customers()->save(
            $c,
            [
                'jump_id' => $jump->id,
                'multimedia_id' => null,
                'is_leader' => true,
                'has_jumped' => false,
                'has_price' => 1800,
                'clave_budget' => 'SS',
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

        $subject = 'Registro de Segundo Salto de ' . $b->org_name . ' en ' . $b->dropzone->name;

        Mail::send(
            'mail/associate_notification',
            array('b' => $b),
            function ($m) use ($b, $subject) {
                $m->to($b->org_email, $b->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject($subject);
            }
        );

        Session::flash('alert-success', 'Booking #' . $b->code . ' Successfully Created');
        return redirect()->route('dz', [$dz->id]);
    }

    public function getSecondJumpByDate()
    {
        return view('pages/admin/secondJump/getByDate');
    }

    public function getSecondJumpByDateDo(Request $request)
    {
        $dSta = Carbon::parse($request->get('due-date-start'));
        $dEnd = Carbon::parse($request->get('due-date-end'));
        $dz = $request->get('dropzone');
        $dropzone = Dropzone::find($dz);
        if ($dropzone == null) {
            return redirect()->back();
        }

        $bookings = Booking::where('is_pending', true)
            ->whereBetween('created_at', [$dSta, $dEnd->addDay()])
            // ->where('created_at','>=',$dSta)
            // ->where('created_at','<=',$dEnd)
            ->where('dropzone_id', '=', $dz)
            ->orderBy('jump_date')
            ->get();


        $headers = [
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',   'Content-type'        => 'text/csv',   'Content-Disposition' => 'attachment; filename=bookings.csv',   'Expires'             => '0',   'Pragma'              => 'public'
        ];

        $filename = 'SegundosSaltos_' . $dropzone->name . '-' . $dSta->format('Ymd') . '_' . $dEnd->format('Ymd') . '.csv';

        $csvconfig = new ExporterConfig();
        $csvconfig->setDelimiter(",")
            ->setFileMode(CsvFileObject::FILE_MODE_WRITE);
        $exporter = new Exporter($csvconfig);

        $zoneFile = array();
        array_push($zoneFile, array('code', 'fecha_reserva', 'fecha_salto', 'nombre', 'apellido', 'email', 'telefono', 'enlace_referidos', 'enlace_invitacion'));
        foreach ($bookings as $b) {
            $link = 'https://reservaparacaidismo.com/mi-reserva/' . $b->code;
            $invite = 'https://reservaparacaidismo.com/referidos/' . $b->code . '/invitacion';
            array_push(
                $zoneFile,
                array(
                    $b->code,
                    $b->created_at->format('d-m-Y'),
                    $b->jump_date->format('d-m-Y'),
                    $b->getLeader()->first_name,
                    $b->getLeader()->last_name,
                    $b->org_email,
                    $b->org_phone,
                    $link,
                    $invite
                )
            );
        }
        $exporter->export($filename, $zoneFile);

        return Response::download($file = $filename, $filename, $headers);
    }

    public function sendSecondJumpMail($bid)
    {
        $b = Booking::find($bid);
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Booking not found');
            return redirect()->back();
        }
        $subject = 'Registro de Segundo Salto de ' . $b->org_name . ' en ' . $b->dropzone->name;

        Mail::send(
            'mail/associate_notification',
            array('b' => $b),
            function ($m) use ($b, $subject) {
                $m->to($b->org_email, $b->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject($subject);
            }
        );
        Session::flash('alert-info', 'Email sent successfully');
        return redirect()->back();
    }
    /**
     * GET DIVER / STAFF / FREQUENT DATA
     */
    public function getFrequentByDate()
    {
        return view('pages/admin/secondJump/getByDate');
    }

    public function getFrequentByDateDo(Request $request)
    {
        $dSta = Carbon::parse($request->get('due-date-start'));
        $dEnd = Carbon::parse($request->get('due-date-end'));
        $dz = $request->get('dropzone');
        $dropzone = Dropzone::find($dz);
        if ($dropzone == null) {
            return redirect()->back();
        }

        $bookings = Booking::where('jump_date', Carbon::parse('28-08-2017'))
            ->orderBy('org_name')
            ->get();


        $headers = [
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',   'Content-type'        => 'text/csv',   'Content-Disposition' => 'attachment; filename=bookings.csv',   'Expires'             => '0',   'Pragma'              => 'public'
        ];

        $filename = 'Frequents-ALL-2017-08-28.csv';

        $csvconfig = new ExporterConfig();
        $csvconfig->setDelimiter(",")
            ->setFileMode(CsvFileObject::FILE_MODE_WRITE);
        $exporter = new Exporter($csvconfig);

        $zoneFile = array();
        array_push($zoneFile, array('code', 'fecha_reserva', 'fecha_salto', 'nombre', 'apellido', 'email', 'telefono', 'enlace_referidos', 'enlace_invitacion'));
        foreach ($bookings as $b) {
            $link = 'https://reservaparacaidismo.com/mi-reserva/' . $b->code;
            $invite = 'https://reservaparacaidismo.com/referidos/' . $b->code . '/invitacion';
            array_push(
                $zoneFile,
                array(
                    $b->code,
                    $b->created_at->format('d-m-Y'),
                    $b->jump_date->format('d-m-Y'),
                    $b->getLeader()->first_name,
                    $b->getLeader()->last_name,
                    $b->org_email,
                    $b->org_phone,
                    $link,
                    $invite
                )
            );
        }
        $exporter->export($filename, $zoneFile);

        return Response::download($file = $filename, $filename, $headers);
    }

    /**
     * UTILITARY METHODS
     */
    public function ajaxGetAvailability($date, $id)
    {
        $d = Carbon::parse($date);
        $dz = Dropzone::find($id);
        $schedules = $dz->schedules()->where('day_week', $d->format('l'))->get();
        return $schedules->toArray();
    }
}
