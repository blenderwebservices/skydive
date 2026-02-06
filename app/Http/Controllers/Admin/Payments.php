<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Payment;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class Payments extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function indexMP($verified = null)
    {
        if ($verified==null) {
            $payments = Payment::where('type', 'LIKE', '%MERCADOPAGO%')
                ->whereNull('is_conciliated')
                ->orderBy('created_at', 'DESC')->get();
        } else {
            $condition = ($verified==1) ? true : false;
            $payments = Payment::where('type', 'LIKE', '%MERCADOPAGO%')
                ->where('is_conciliated', $condition)
                ->orderBy('created_at', 'DESC')->get();
        }
        return view('pages/admin/payments/index_mp')->with('payments', $payments)->with('verified', $verified);
    }

    public function verify($payment)
    {
        $p = Payment::find($payment);
        if ($p==null) {
            Session::flash('alert-danger', 'Payment NOT FOUND!');
            return redirect()->back();
        }
        $b = $p->booking;
        if ($b==null) {
            Session::flash('alert-danger', 'INVALID Booking!');
            return redirect()->back();
        }

        $string = $p->transaction_string;
        if (strpos($string, 'approved') !== false) {
            $p->is_verified = true;
            $p->is_conciliated = true;
            $p->is_conciliated_by = Sentinel::getUser()->id;
            $p->update();
            $this->checkConfirmationStatus($b);
            Session::flash('alert-info', 'Payment UPDATED & PROCESSED!');
            return redirect()->back();
        } else if (strpos($string, 'in_process') !== false) {
            $p->transaction_string = str_replace('in_process', 'approved', $string);

            $string = $p->concept;
            $string = substr($string, strpos($string, "$")+1, (strpos($string, $p->currency)-1)-strpos($string, "$"));
            if ($p->amount==0) {
                $p->amount = intval($string);
            }

            $p->is_verified = true;
            $p->is_conciliated = true;
            $p->is_conciliated_by = Sentinel::getUser()->id;
            $p->update();
            $this->checkConfirmationStatus($b);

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
            if ($b->promo_id==$b->dropzone->getPromoActive()->id and $b->getReservationDiff()!=0) {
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

            if ($b->getReferralBySon()!=null) {
                $referral = $b->getParentBooking();
                if ($referral!=null  and $referral->getReservationDiff()!=0) {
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
        } else {
            $p->is_conciliated = true;
            $p->is_conciliated_by = Sentinel::getUser()->id;
            $p->update();
            $this->checkConfirmationStatus($b);
            Session::flash('alert-info', 'Payment UPDATED & PROCESSED!');
            return redirect()->back();
        }

        Session::flash('alert-info', 'Payment UPDATED & PROCESSED!');
        return redirect()->back();
    }

    public function decline($payment)
    {
        $p = Payment::find($payment);
        if ($p==null) {
            Session::flash('alert-danger', 'Payment NOT FOUND!');
            return redirect()->back();
        }
        $b = $p->booking;
        if ($b==null) {
            Session::flash('alert-danger', 'INVALID Booking!');
            return redirect()->back();
        }

        $string = $p->transaction_string;
        if (strpos($string, 'approved') !== false) {
            $p->is_conciliated = true;
            $p->is_conciliated_by = Sentinel::getUser()->id;
            $p->update();
            Session::flash('alert-info', 'Payment UPDATED & PROCESSED!');
            return redirect()->back();
        }
        $p->transaction_string = str_replace('in_process', 'rejected', $string);

        if ($p->amount!=0) {
            $p->amount = 0;
        }

        $p->update();
        Mail::send(
            'mail/payment_rejected',
            array('b' => $b),
            function ($m) use ($b) {
                $m->to($b->org_email, $b->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject('Tu pago ha sido declinado '.$b->dropzone->name);
            }
        );
        $this->checkConfirmationStatus($b);

        Session::flash('alert-danger', 'Please Get In Contact With the Customer!');
        return redirect()->back();
    }


    public function getInnerSubstring($string, $delim)
    {
        // "foo a foo" becomes: array(""," a ","")
        $string = explode($delim, $string, 3); // also, we only need 2 items at most
        // we check whether the 2nd is set and return it, otherwise we return an empty string
        return isset($string[1]) ? $string[1] : '';
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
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
        if ($b==null) {
            Session::flash('alert-danger', 'Booking or Customer Not Found');
            return redirect()-back();
        }

        $cl = $b->getLeader();
        $p = $b->getPayments();
        Mail::send(
            'mail/booking_payment',
            array('b' => $b,'ps'=>$p),
            function ($m) use ($b, $cl) {
                $m->to($b->org_email, $b->org_name)
                    ->subject('Confirmacion de Reserva para '.$b->org_name)
                    ->bcc($b->seller->email)
                    ->bcc(Sentinel::getUser()->email)
                    ->from($b->seller->email, 'Reservaciones Skydive Cuautla');
            }
        );

        Session::flash('alert-success', 'Email Sent Successfully!');
        return redirect()->route('bookings.info', [$b->id]);
    }

    /**
     * OPEN PAY METHODS
     */

    public function openPayPanel($verified = null)
    {
        if ($verified==null) {
            $payments = Payment::where('type', 'LIKE', '%OPENPAY%')
                ->orWhere('type', 'LIKE', 'OPENPAY%')
                ->whereNull('is_conciliated')
                ->orderBy('created_at', 'DESC')->get();
        } else {
            $condition = ($verified==1) ? true : false;
            $matchThese = ['type'=>'%OPENPAY%', 'is_conciliated' => $condition ];
            $orThese = ['type'=>'OPENPAY%', 'is_conciliated' => $condition ];
            $payments = Payment::where($matchThese)
               ->orWhere($orThese)
               ->orderBy('created_at', 'DESC')->take(100)->get();
        }
        return view('pages/admin/payments/index_openpay')->with('payments', $payments)->with('verified', $verified);
    }

    public function openPayPanelByDate($from = null, $to = null)
    {

        $from = ( isset($from) ) ? Carbon::parse($from) : Carbon::now()->subMonth() ;
        $to = ( isset($to) ) ? Carbon::parse($to) : Carbon::now();

        Log::info('FROM -> '. $from .' | TO -> '.$to);
        $payments = Payment::where('type', 'LIKE', 'OPENPAY%')
            //->whereBetween('created_at',array($from->format('Y-m-d'), $to->format('Y-m-d')))
            ->where('created_at', '>=', $from->format('Y-m-d'))
            ->Where('created_at', '<=', $to->addDay()->format('Y-m-d'))
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('pages/admin/payments/index_openpay')
            ->with('from', $from->format('Y-m-d'))
            ->with('to', $to->subDay()->format('Y-m-d'))
            ->with('payments', $payments);
    }
}
