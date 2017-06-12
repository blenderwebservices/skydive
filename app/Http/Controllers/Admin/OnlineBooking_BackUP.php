<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Customer;
use App\Dropzone;
use App\Jump;
use App\Payment;
use App\Referral;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OnlineBooking extends Controller
{
    private $_api_context;

    public function __construct()
    {
        require_once base_path('vendor/mercadopago/sdk/lib/mercadopago.php');
        $this->_api_context = new \MP(
            'APP_USR-5362752873498941-101315-7cc3466f96c5c19ee1580a39efe0c944__LD_LB__-62988176' //Access Token
        );
    }

    public function selectionDropzone(){
        return view('pages/booking/dropzone');
    }
    public function selectionJump(Request $request, $iDz,$ref=null){
        $dz = Dropzone::find($iDz);
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->route('home');
        }

        if($ref!=null){
            $booking = Booking::where('code',$ref)->first();
            if($booking==null){
                Session::flash('alert-danger','Código de Referencia Inválido');
                return view('pages/booking/selection')
                    ->with('code','INVALIDO')
                    ->with('dz',$dz);
            }

            if(Carbon::now()>$booking->jump_date->subDays(4)){ // Fuera de Fecha / Invitación Expirada
                return view('pages/booking/selection')
                    ->with('dz',$dz)
                    ->with('code','EXPIRADO')
                    ->with('ref',$booking);
            }

            if($booking->getReservationDiff()==0){ // Enviar a Objetivo Cumplido
                return view('pages/booking/selection')
                    ->with('dz',$dz)
                    ->with('code','CUMPLIDO')
                    ->with('ref',$booking);
            }

            $request->session()->put('ref',$ref);
            return view('pages/booking/selection')->with('dz',$dz)->with('ref',$booking);
        }
        return view('pages/booking/selection')->with('dz',$dz);
    }

    public function selectionPax(Request $request, $iDz, $iDj){
        $dz = Dropzone::find($iDz);
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->route('online.step.zero');
        }

        $jp = Jump::find($iDj);
        if($dz==null){
            Session::flash('alert-danger','Tipo de Salto Inválida');
            return redirect()->route('online.step.zero');
        }

        $request->session()->put('dz',$iDz);
        $request->session()->put('jump',$iDj);

        if($request->session()->get('ref')!=null){
            $b = Booking::where('code',$request->session()->get('ref'))->first();
            return view('pages/booking/pax')
                ->with('ref',$b)
                ->with('dz',$dz)
                ->with('jp',$jp);
        }
        return view('pages/booking/pax')
            ->with('dz',$dz)
            ->with('jp',$jp);


    }

    public function selectionPaxPost(Request $request, $iDz, $iDj){
        $dz = Dropzone::find($iDz);
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->back();
        }

        $jp = Jump::find($iDj);

        if($dz==null){
            Session::flash('alert-danger','Tipo de Salto Inválida');
            return redirect()->back();
        }

        $this->validate($request,[
            'pax' => 'required|numeric',
        ]);

        $pax = $request->get('pax');

        $request->session()->put('people',$pax);

        if($request->session()->get('ref')!=null){
            $b = Booking::where('code',$request->session()->get('ref'))->first();
            return view('pages/booking/calendar')
                ->with('ref',$b)
                ->with('dz',$dz)
                ->with('jp',$jp);
        }

        return view('pages/booking/calendar')
            ->with('dz',$dz)
            ->with('jp',$jp);

    }

    public function paymentDo (Request $request, $iDz){
        $dz = Dropzone::find($iDz);
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->back();
        }

        $jump = Jump::find($request->session()->get('jump_id'));
        if($dz==null){
            Session::flash('alert-danger','Tipo de Salto Inválida');
            return redirect()->back();
        }

        $code = $request->session()->get('code');
        if($code==null){
            Session::flash('alert-danger','Error');
            return redirect()->back();
        }
        $jump_date = Carbon::parse($request->session()->get('jump_date'));
        $jump_time = $request->session()->get('jump_time');
        $people = $request->session()->get('people');

        // Inicia MercadoPago
        $this->mercadoPagoProcess(
            intval($request->session()->get('total_payment')),
            $request->get('token')
        );

        $total_payment = intval($request->session()->get('total_payment'));
        $card_token = $request->get('token');
        $payment_data = array(
            "transaction_amount" => $total_payment,
            "token" => $card_token,
            "description" => $people." x ".$jump->description,
            "installments" => 1,
            "payment_method_id" => $request->get('paymentMethodId'),
            "external_reference" => $request->session()->get('code'),
            "payer" => array (
                "email" => $request->get('email')
                ),
            "additional_info" => array(
                "payer" => array(
                    "first_name" => $request->session()->get('org_firstname'),
                    "last_name" => $request->session()->get('org_lastname')
                )
            )
        );

        $payment = $this->_api_context->post("/v1/payments",$payment_data);


        if($payment['status']==201){

            $payment_status = null;
            switch($payment['response']['status']){
                case "approved":
                    if($payment['response']['status_detail']=="accredited"){
                        $payment_status = 'accredited';
                    }
                    break;
                case "in_process":
                    if($payment['response']['status_detail']=="pending_contingency"){
                        $payment_status = 'pending_contingency';
                    } else if($payment['response']['status_detail']=="pending_review_manual") {
                        $payment_status = 'pending_review_manual';
                    }
                    break;
                case "rejected":
                    switch($payment['response']['status_detail']){
                        case "cc_rejected_bad_filled_card_number":
                            Session::flash('alert-danger','Pago Rechazado: Revisa el número de tarjeta.');
                            return redirect()->back();
                        case "cc_rejected_bad_filled_date":
                            Session::flash('alert-danger','Pago Rechazado: Revisa la fecha de vencimiento.');
                            return redirect()->back();
                        case "cc_rejected_bad_filled_other":
                            Session::flash('alert-danger','Pago Rechazado: Revisa los datos.');
                            return redirect()->back();
                        case "cc_rejected_bad_filled_security_code":
                            Session::flash('alert-danger','Pago Rechazado: Revisa el código de seguridad.');
                            return redirect()->back();
                        case "cc_rejected_blacklist":
                            Session::flash('alert-danger','Pago Rechazado: No pudimos procesar tu pago.');
                            return redirect()->back();
                        case "cc_rejected_call_for_authorize":
                            Session::flash('alert-danger','Pago Rechazado: Debes autorizar ante '.$payment['response']['payment_method_id'].' el pago de '.$payment['response']['transaction_amount'].' a MercadoPago');
                            return redirect()->back();
                        case "cc_rejected_card_disabled":
                            Session::flash('alert-danger','Pago Rechazado: Llama a '.$payment['response']['payment_method_id'].' para que active tu tarjeta. El teléfono está al dorso de tu tarjeta.');
                            return redirect()->back();
                        case "cc_rejected_card_error":
                            Session::flash('alert-danger','Pago Rechazado: No pudimos procesar tu pago.');
                            return redirect()->back();
                        case "cc_rejected_duplicated_payment":
                            Session::flash('alert-danger','Pago Rechazado: Ya hiciste un pago por ese valor. Si necesitas volver a pagar usa otra tarjeta u otro medio de pago.');
                            return redirect()->back();
                        case "cc_rejected_high_risk":
                            Session::flash('alert-danger','Pago Rechazado: Ya hiciste un pago por ese valor. Si necesitas volver a pagar usa otra tarjeta u otro medio de pago.');
                            return redirect()->back();
                        case "cc_rejected_insufficient_amount":
                            Session::flash('alert-danger','Pago Rechazado: Fondos Insuficientes.');
                            return redirect()->back();
                        case "cc_rejected_invalid_installments":
                            Session::flash('alert-danger','Pago Rechazado: '.$payment['response']['payment_method_id'].' no procesa pagos en '.$payment['response']['additional_info']['installments'].' cuotas.');
                            return redirect()->back();
                        case "cc_rejected_max_attempts":
                            Session::flash('alert-danger','Pago Rechazado: Llegaste al límite de intentos permitidos. Elige otra tarjeta u otro medio de pago.');
                            return redirect()->back();
                        case "cc_rejected_other_reason":
                            Session::flash('alert-danger','Pago Rechazado: '.$payment['response']['payment_method_id'].' no procesó el pago.');
                            return redirect()->back();
                        default:
                            Session::flash('alert-danger','Pago Rechazado: Por razones desconocidas no pudimos procesar tu pago.');
                            return redirect()->back();
                    }
                    break;
                default:
                    Session::flash('alert-danger','Hubo un error al procesar tu pago, por favor verifica tus datos.');
                    return redirect()->back();
            }

        } else {
            Session::flash('alert alert-danger','Error con la tarjeta o datos, por favor revise todos los datos, o intente con otra tarjeta.');
            return redirect()->back();
        }
        // FIN MercadoPago

            $b = new Booking();
            $b->code = $code;
            $b->jump_date = $jump_date;
            $b->jump_time = $jump_time;
            $b->budget = $request->session()->get('budget');
            $b->follow_date = $request->session()->get('follow_date');
            $b->comments = $request->session()->get('comments');
            $b->is_confirmed = 3; // Crear usuario onlinebooking
            $b->seller_id = 3;

            $b->promo_id = ($dz->getPromoActive()!=null) ? $dz->getPromoActive()->id : null;

            $dz->bookings()->save($b);

            /*$deposit = true;
            if($request->session()->get('org_payment')=="D"){
                $deposit = false;
            }*/

            $has_price = $jump->desired_price;
            if($request->session()->get('org_payment')=="D"){
                $has_price = $jump->regular_price;
            }

            $c = new Customer();
            $c->first_name = $request->session()->get('org_firstname');
            $c->last_name = $request->session()->get('org_lastname');
            $c->email = $request->session()->get('org_email');
            $c->phone = $request->session()->get('org_phone');
            $c->phone_work = '123'.str_random(4);
            $c->phone_mobile = '123'.str_random(4);
            $b->customers()->save($c,
                [
                    'jump_id'=>$jump->id,
                    'multimedia_id'=>null,
                    'is_leader'=>true,
                    'has_jumped'=>false,
                    'has_price'=>$has_price,
                    'clave_budget'=>'ONLINE BOOKING',
                ]
            );

            $b->org_name = $c->first_name.' '.$c->last_name;
            $b->org_email = $c->email;
            $b->org_phone = $c->phone;
            $b->update();

            $max = $request->session()->get('people');
            if($max>1){
                for($i=2;$i<=$max;$i++){
                    $c = new Customer();

                    /*$deposit = true;
                    if($request->session()->put('paym_pax'.$i,$request->get('InputPayment'.$i))=="D"){
                        $deposit = false;
                    }**/

                    $has_price = $jump->desired_price;
                    if($request->session()->get('InputPayment'.$i)=="D"){
                        $has_price = $jump->regular_price;
                    }
                    $c->first_name = $request->session()->get('name_pax'.$i);
                    $c->last_name =  $request->session()->get('last_pax'.$i);
                    $c->email = 'Jumper#'.$i.'@mail.com';
                    $c->phone = '123'.str_random(4);
                    $c->phone_work = '123'.str_random(4);
                    $c->phone_mobile = '123'.str_random(4);
                    $b->customers()->save($c,
                        [
                            'jump_id'=>$jump->id,
                            'multimedia_id'=>null,
                            'is_leader'=>true,
                            'has_jumped'=>false,
                            'has_price'=>$has_price,
                            'clave_budget'=>'ONLINE BOOKING',
                        ]);
                }
            }

             /*
              * REGISTER PAYMENT
              */
            if($payment_status!=null and ($payment['response']['status']=='approved' or  $payment['response']['status']=='in_process')){

                $p = new Payment();
                $p->id = $payment["response"]["id"];
                $p->booking_id = $b->id;
                $p->created_at = Carbon::now('America/Mexico_City');
                $p->transaction_string = $payment['response']['status'].' | '.$payment["response"]["id"];
                $p->type = 'Pago en Linea | '.$payment["response"]["statement_descriptor"];

                if($payment['response']['status']=='approved'){

                    $p->concept = $payment["response"]["statement_descriptor"].
                        ' | '.$payment["response"]["payment_type_id"].
                        ' | '.$payment["response"]["payment_method_id"];
                    $p->amount = $payment["response"]["transaction_amount"];
                    $p->is_verified = true;

                } else {
                    $p->concept = $payment["response"]["statement_descriptor"].
                        ' | '.$payment["response"]["transaction_amount"].
                        ' '.$payment["response"]["currency_id"].
                        ' | '.$payment["response"]["payment_type_id"].
                        ' | '.$payment["response"]["payment_method_id"];
                    $p->amount = 0;
                    $p->is_verified = false;
                }
                $p->currency = $payment["response"]["currency_id"];
                $p->additional_data = json_encode($payment);

                $p->save();
                /*
                 * REGISTER REFERRAL
                 */
                if($request->session()->get('ref')!=null){

                    $referral =  Booking::where('code',$request->session()->get('ref'))->first();
                    if($referral!=null){
                        $ref = new Referral();
                        $ref->code = $referral->code.'_'.$b->code;
                        $ref->referredBy_code = $referral->code;
                        $ref->referredBy_id = $referral->id;
                        $ref->taken_flag = true;
                        $ref->taken_booking_code = $b->code;
                        $ref->taken_booking_id = $b->id;
                        $ref->date = Carbon::now('America/Mexico_City');
                        $ref->is_confirmed = true;
                        $ref->amount = ($payment['response']['status']=='approved') ? $ref->promotion->promo_amount : 0;
                        $ref->save();

                        // Referral Benefit

                        if($payment['response']['status']=='approved'){
                            $p = new Payment();
                            $p->booking_id = $referral->id;
                            $p->created_at = Carbon::now();
                            $p->transaction_string = $referral->org_name;

                            $p->type = 'INVITADO';
                            $p->amount = $ref->promotion->promo_amount;
                            $p->currency = 'MXN';
                            $p->is_verified = true;
                            $p->save();

                            Mail::send('mail/referral_addition',
                                array('b' => $b,'ref',$referral),
                                function ($m) use($b,$referral) {
                                    $m->to($referral->org_email,$referral->org_name)
                                        ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                        ->subject(''.$b->org_name.' ha aceptado tu Invitación en '.$b->dropzone->description);
                                });
                        }
                    }
                }
                /*
                 * END REFERRAL
                 */

                if($payment_status=="pending_contingency"){
                    Mail::send('mail/mail_inprocess',
                        array('b' => $b,'pending'=>$payment_status),
                        function ($m) use($b) {
                            $m->to($b->org_email,$b->org_name)
                                ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->description);
                        });
                } else if($payment_status=="pending_review_manual"){
                    Mail::send('mail/mail_inprocess',
                        array('b' => $b,'pending'=>$payment_status),
                        function ($m) use($b) {
                            $m->to($b->org_email,$b->org_name)
                                ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->description);
                        });
                } else {
                    Mail::send('mail/mail_success_approved', array('b' => $b,'ps'=>$b->getPayments()),
                        function ($m) use($b) {
                            $m->to($b->org_email,$b->org_name)
                                ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->description);
                        });
                }

                return redirect()->route('online.step.seven',[$b->dropzone->id,$b->code]);
            }
            else {
                Mail::send(
                    'mail.booking_confirmation',
                    array('b'=>$b),
                    function ($m) use($b) {
                        $m->to($b->org_email,$b->org_name)
                            ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                            ->subject($b->dropzone->description.' '.$b->org_name);
                    });
                Session::flash('alert-danger','Error, Tarjeta Rechazada, por favor intente de nuevo en unos segundos o con otra tarjeta');
                return redirect()->back();
            }

    }

    public function selectionDate(){

    }
    public function selectionNames(){

    }
    public function selectionTerms(){

    }
    public function selectionPayment(){

    }

    public function paymentSuccess(Request $request, $iDz, $code){
        $dz = Dropzone::find($iDz);
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->back();
        }
        $b = $dz->bookings()->where('code',$code)->first();
        if($b==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->back();
        }
        return view('pages/booking/booking_success')->with('dz',$dz)->with('b',$b);
    }

    public function receivePayment(Request $request) {

        if($request->get('type')!=null and $request->get('data')!=null){

            $type = $request->get('type');
            $data = $request->get('data');

            if (count($request->json()->all())) {
                $json = $request->json()->all();
            }

            /*
            Log::info('TYPE '.$type);
            Log::info('DATA '.implode($data));

            Log::info('RESPONSE'.$json['id']);
            Log::info('RESPONSE'.$json['live_mode']);
            Log::info('RESPONSE'.$json['type']);
            Log::info('RESPONSE'.$json['date_created']);
            Log::info('RESPONSE'.$json['user_id']);
            Log::info('RESPONSE'.$json['api_version']);
            Log::info('RESPONSE'.$json['action']);
            Log::info('RESPONSE'.$json['data']['id']);*/

            Mail::raw('NEW PAYMENT: \n | ID:' .$json['id']
                .' | Live_mode: '.$json['live_mode']
                .' | TYPE:'.$json['type']
                .' | ACTION: '.$json['action']
                .' | DATA-ID:'.$json['data']['id']
                .' | DATE_CREATED: '.$json['date_created']
                .' ||| FULL STRING: '.implode($data),
                function ($m) use ($json) {
                    $m->to('webmaster@skydivecuautla.com')
                        ->subject('Payment Received #'.$json['id']);
                });

            if ($json['type'] == 'payment'){ // IF THE TRANSACTION IS A PAYMENT

                $payment = $this->_api_context->get('/v1/payments/'.$json['data']['id']); // GETS THE PAYMENT

                if ($payment["status"] == 200) { // GOT THE PAYMENT SUCCESSFULLY

                    $code = $payment['response']['external_reference'];

                    if(Payment::find($payment["response"]["id"])!=null){
                        $p = Payment::find($payment["response"]["id"]);
                    } else {
                        $p = new Payment();
                        $p->id = $payment["response"]["id"];
                    }

                    if(Booking::where('code','LIKE',$code)->whereNull('deleted_at')->first()!=null){
                        $b = Booking::where('code','LIKE',$code)->whereNull('deleted_at')->first();
                        $p->booking_id = $b->id;
                    }

                    $p->created_at = Carbon::now();
                    $p->transaction_string = $payment['response']['status'].' | '.$payment["response"]["id"];
                    $p->concept = $payment["response"]["statement_descriptor"].
                        ' | '.$payment["response"]["payment_type_id"].
                        ' | '.$payment["response"]["payment_method_id"].
                        ' | '.$payment["response"]["transaction_amount"];
                    $p->type = 'Pago en Linea | '.$payment["response"]["statement_descriptor"];
                    $p->amount = $payment["response"]["transaction_amount"];
                    $p->currency = $payment["response"]["currency_id"];
                    $p->additional_data = json_encode($payment);
                    $p->is_verified = false;

                    if(Payment::find($payment["response"]["id"])!=null){
                        $p->update();
                    } else {
                        $p->save();
                    }

                    if($payment['response']['status']=='approved'){ // CHECKS THE PAYMENT APPROVAL
                        $p->is_verified = true;
                        $p->update();
                        $template = 'mail/mail_success_approved';

                    } else if($payment['response']['status']=='in_process') { // PAYMENT IS IN PROCESS OF APPROVAL OR REJECTION
                        $p->is_verified = false;
                        $p->update();
                        $template = 'mail/mail_inprocess';

                    } else if($payment['response']['status']=='rejected'){ // PAYMENT IS NOT APPROVED
                        $p->is_verified = false;
                        $p->amount = 0;
                        $p->update();
                        $template = 'mail/mail_rejected';

                    }

                    if($b!=null){ // CHECK THAT A BOOKING EXISTS
                        $this->checkConfirmationStatus($b);
                        Mail::send($template,
                            array('b' => $b,'ps'=>$b->getPayments()),
                            function ($m) use($b) {
                                $m->to($b->org_email,$b->org_name)
                                    ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                    ->subject($b->dropzone->description.' '.$b->org_name);
                            });
                    } else { // DIDN'T FIND A BOOKING
                        Mail::raw($p->additional_data,
                            function ($m) use($b) {
                                $m->to('webmaster@skydivecuautla.com')
                                    ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                    ->subject();
                            });
                    }
                    return response('OK',200);
                } else { // DID NOT GET THE PAYMENT
                    Log::info($payment["status"]);
                    return response('OK',200);
                }
            }
            // SEND EMAIL
            return response('OK',200);

        } else {  // TYPE AND DATA ARE EMPTY
            return response(400);
        }
    }

    public function checkConfirmationStatus($b){
        if($b->getPaymentsTotal()>=$b->getDepositTotal()){
            $b->is_confirmed=3;
        } else {
            if($b->getPaymentsTotal()>=($b->getDepositTotal()/2)){
                $b->is_confirmed=2;
            } else {
                if($b->getPaymentsTotal()>0){
                    $b->is_confirmed=1;
                } else{
                    $b->is_confirmed=0;
                }
            }
        }
        $b->save();
    }

    /**
     * Mercado Pago
     */
    public function mercadoPagoProcess (){

    }


    /**
     * My BOOKING
     */
    public function myBooking (){
        return view('pages/booking/mybooking/1-code');
    }
    public function myBookingDo (Request $request){
        $this->validate($request,[
            'code'=>'required|max:255'
        ]);
        $code = $request->get('code');
        $b = Booking::where('code','LIKE',$code)->first();

        if($b!=null){
            return redirect()->route('my.booking.code',[$b->code]);
        } else {
            Session::flash('alert-danger','Código no Válido');
            return redirect()->back();
        }

    }
    public function myBookingInfo ($code){
        $b = Booking::where('code','LIKE',$code)->first();

        if($b!=null){
            return view('pages/booking/mybooking/3-referral')->with('b',$b)->with('dz',$b->dropzone);
        } else {
            Session::flash('alert-danger','Código no Válido');
            return redirect()->route('my.booking');
        }

    }
    public function myBookingInfoConfirm (Request $request, $code){
        $b = Booking::where('code','LIKE',$code)->first();
        if($b!=null){
            foreach($b->customers as $c){
                $c->first_name = ($request->get('first_name'.$c->id)!=$c->first_name) ? $request->get('first_name'.$c->id) : $c->first_name;
                $c->last_name = ($request->get('last_name'.$c->id)!=$c->last_name) ? $request->get('last_name'.$c->id) : $c->last_name;
                $c->update();
            }
            if($b->is_confirmed==1 or $b->is_confirmed==0) $b->is_confirmed=2;

            $b->update();
            return redirect()->route('my.booking.code',[$b->code]);
        } else {
            Session::flash('alert-danger','Código no Válido');
            return redirect()->route('my.booking');
        }

    }

    public function myBookingPayment (Request $request, $code){

    }

    Public function myBookingPaymentDo (Request $request, $code){

    }
}
