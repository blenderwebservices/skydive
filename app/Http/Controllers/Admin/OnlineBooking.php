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
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

use Openpay;

class OnlineBooking extends Controller
{
    private $_api_context;
    private $_openpay;

    public function __construct()
    {
        require_once base_path('vendor/mercadopago/sdk/lib/mercadopago.php');
        $this->_api_context = new \MP(
            'APP_USR-5362752873498941-101315-7cc3466f96c5c19ee1580a39efe0c944__LD_LB__-62988176' //Access Token
        );
        
        $this->_openpay = \Openpay::getInstance('mk7e0z5xras6v7qblvuo','sk_dfb8342ae7624e37bb885bab1902d5e1');

        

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


    public function paymentDo (Request $request, $iDz) {
        // Checks is Valid Dropzone
        $dz = Dropzone::find($iDz);
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->back();
        }

        // Checks that is a valid jump type
        $jump = Jump::find($request->session()->get('jump_id'));
        if($dz==null){
            Session::flash('alert-danger','Tipo de Salto Inválida');
            return redirect()->back();
        }

        // Checks that the reservation already has a code
        $code = $request->session()->get('code');
        if($code==null){
            Session::flash('alert-danger','Error');
            return redirect()->back();
        }
        // Gets Date & Hour & People Qty for the Booking
        $jump_date = Carbon::parse($request->session()->get('jump_date'));
        $jump_time = $request->session()->get('jump_time');
        $people = $request->session()->get('people');
        $has_ref = $request->session()->get('ref');

        /*
         * OpenPay process
         */ 

        // Creates Customer for the Transaction
        $customer = $this->createOpenpayCustomer(
            $request->session()->get('org_firstname'),
            $request->session()->get('org_lastname'),
            $request->session()->get('org_email'),
            $request->session()->get('org_phone')
        );

        // Process the payment with openpay API
        $payment = $this->openPayProcess(
            $request,
            $customer,
            $people." x ".$jump->description." (Reserva #".$code.")",
            intval($request->session()->get('total_payment'))
        );

        // Check Payment Status
        $payment_is_valid=$this->openPayValidation($payment);
        
        if($payment_is_valid){
            $b = App\Booking::create(
                ['code'=>$code],
                ['jump_date'=>$jump_date],
                ['jump_time'=>$jump_time],
                ['budget'=>$request->session()->get('budget')],
                ['follow_date'=>$request->session()->get('follow_date')],
                ['comments'=>$request->session()->get('comments')],
                ['is_confirmed'=>2],
                ['seller_id'=>3],
                ['promo_id'=>($dz->getPromoActive()!=null) ? $dz->getPromoActive()->id : null]
                );
            
            $has_price = $this->hasPrice($request,$jump);

            $organizer = $this->createOrganizer($request,$b, $jump, $has_price);
            
            $this->createGroupCustomers ($request, $b, $jump, $people);

            $this->saveBookingPayment($payment,$b);

            $this->checkInBookingReferrals($request, $b, $people);

            $this->checkParentBookingReferral($request, $b, $people, $has_ref);

            $this->openPaySendMails($b);

            $request->session()->flush();
            Session::flash('alert alert-success','Tu Reservación fue Procesada Satisfactoriamente!');
            Session::flash('alert alert-info','Estado del Pago: '.$payment_status);
            return redirect()->route('online.step.seven',[$b->dropzone->id,$b->code]);
        } else {
            return redirect()->back();
        }
    }



    public function selectionDate(){}
    public function selectionNames(){}
    public function selectionTerms(){}
    public function selectionPayment(){}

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
     * OpenPay Methods
     */

    public function createOpenpayCustomer ($name, $last, $phone, $email){
        return array(
                    'name' => $name,
                    'last_name' => $last,
                    'phone_number' => $phone,
                    'email' => $email
                    );
    } 
    public function openPayProcess(
                                Request $request,
                                $customer,
                                $description,
                                $amount
                            ){

        $token = $request->get('token_id');
        $device_session_id = $request->get('device_session_id');

        $chargeData = array(
            'method' => 'card',
            'source_id' => $token,
            'amount' => (float)$amount,
            'description' => $description,
            'device_session_id' => $device_session_id,
            'customer' => $customer
            );

        $charge = $this->_openpay->charges->create($chargeData);
        Log::info('Response ------> '.$charge);
        return $charge;
    }

  
    /**
     * Mercado Pago
     */
    public function mercadoPagoProcess (
                                $request,
                                $description,
                                $total_payment,
                                $card_token){

        $payment_data = array(
            "transaction_amount" => $total_payment,
            "token" => $card_token,
            "description" => $description,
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

        return $this->_api_context->post("/v1/payments",$payment_data);
    }

    public function openPayValidation ($payment) {
        switch($payment['status']=='completed'){
            return true;
        } else {
            Session::flash('alert-danger',$payment['description'])
            return false;
        }
    }
    public function mercadoPagoValidation ($payment){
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
                            return null;
                        case "cc_rejected_bad_filled_date":
                            Session::flash('alert-danger','Pago Rechazado: Revisa la fecha de vencimiento.');
                            return null;
                        case "cc_rejected_bad_filled_other":
                            Session::flash('alert-danger','Pago Rechazado: Revisa los datos.');
                            return null;
                        case "cc_rejected_bad_filled_security_code":
                            Session::flash('alert-danger','Pago Rechazado: Revisa el código de seguridad.');
                            return null;
                        case "cc_rejected_blacklist":
                            Session::flash('alert-danger','Pago Rechazado: No pudimos procesar tu pago.');
                            return null;
                        case "cc_rejected_call_for_authorize":
                            Session::flash('alert-danger','Pago Rechazado: Debes autorizar ante '.$payment['response']['payment_method_id'].' el pago de '.$payment['response']['transaction_amount'].' a MercadoPago');
                            return null;
                        case "cc_rejected_card_disabled":
                            Session::flash('alert-danger','Pago Rechazado: Llama a '.$payment['response']['payment_method_id'].' para que active tu tarjeta. El teléfono está al dorso de tu tarjeta.');
                            return null;
                        case "cc_rejected_card_error":
                            Session::flash('alert-danger','Pago Rechazado: No pudimos procesar tu pago.');
                            return null;
                        case "cc_rejected_duplicated_payment":
                            Session::flash('alert-danger','Pago Rechazado: Ya hiciste un pago por ese valor. Si necesitas volver a pagar usa otra tarjeta u otro medio de pago.');
                            return null;
                        case "cc_rejected_high_risk":
                            Session::flash('alert-danger','Pago Rechazado: Ya hiciste un pago por ese valor. Si necesitas volver a pagar usa otra tarjeta u otro medio de pago.');
                            return null;
                        case "cc_rejected_insufficient_amount":
                            Session::flash('alert-danger','Pago Rechazado: Fondos Insuficientes.');
                            return null;
                        case "cc_rejected_invalid_installments":
                            Session::flash('alert-danger','Pago Rechazado: '.$payment['response']['payment_method_id'].' no procesa pagos en '.$payment['response']['additional_info']['installments'].' cuotas.');
                            return null;
                        case "cc_rejected_max_attempts":
                            Session::flash('alert-danger','Pago Rechazado: Llegaste al límite de intentos permitidos. Elige otra tarjeta u otro medio de pago.');
                            return null;
                        case "cc_rejected_other_reason":
                            Session::flash('alert-danger','Pago Rechazado: '.$payment['response']['payment_method_id'].' no procesó el pago.');
                            return null;
                        default:
                            Session::flash('alert-danger','Pago Rechazado: Por razones desconocidas no pudimos procesar tu pago.');
                            return null;
                    }
                    break;
                default:
                    Session::flash('alert-danger','Hubo un error al procesar tu pago, por favor verifica tus datos.');
                    return null;
            }

        } else {
            Session::flash('alert alert-danger','Error con la tarjeta o datos, por favor revise todos los datos, o intente con otra tarjeta.');
            return null;
        }
        return $payment_status;
    }

    public function saveBookingPayment ($payment, $b){
        $p = new Payment();
        $p->additional_data = json_encode($payment);

        $p->booking_id = $b->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->transaction_string = $payment['status'].' | '.$payment["id"];
        $p->type = 'Pago en Linea | '.'OPENPAY';

        $p->concept = $payment["status"].
            ' | '.$payment["transaction_type"].
            ' | '.$payment["card"]["type"].' ('.$payment["card"]["brand"].')';
        $p->amount = $payment["amount"];
        $p->currency = $payment["currency"];
        $p->is_verified = true;
        
        $b->is_confirmed = 3;
        $b->update();
        $p->save();
    }

    public function methodPaymentProcess($payment,$b){
        $p = new Payment();
        $p->id = $payment["response"]["id"];
        $p->booking_id = $b->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->transaction_string = $payment['response']['status'].' | '.$payment["response"]["id"];
        $p->type = 'Pago en Linea | '.'MERCADOPAGO';

        if($payment['response']['status']=='approved'){

            $p->concept = 'MERCADOPAGO'.
                ' | '.$payment["response"]["payment_type_id"].
                ' | '.$payment["response"]["payment_method_id"];
            $p->amount = $payment["response"]["transaction_amount"];
            $p->is_verified = true;
            $b->is_confirmed = 3;
        } else {
            $p->concept = 'MERCADOPAGO'.
                ' |$'.$payment["response"]["transaction_amount"].
                ''.$payment["response"]["currency_id"].
                ' | '.$payment["response"]["payment_type_id"].
                ' | '.$payment["response"]["payment_method_id"];
            $p->amount = 0;
            $p->is_verified = false;
            $b->is_confirmed = 2;
        }
        $b->update();
        $p->currency = $payment["response"]["currency_id"];
        $p->additional_data = json_encode($payment);

        $p->save();
    }

    public function mercadoPagoSendMails($b,$payment_status){

        $files = [
                [
                    "pdf/SKYDIVE_CUAUTLA-min.pdf",
                    "Skydive_Cuautla.pdf",
                    "application/pdf"
                ],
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

        if($payment_status=="pending_contingency"){
            Mail::send('mail/mail_inprocess',
                array('b' => $b,'pending'=>$payment_status),
                function ($m) use($b, $files) {
                    $m->to($b->org_email,$b->org_name)
                        ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                        ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->name);
                    switch($b->dropzone_id){
                        case 2:
                            $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                            $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                            break;
                        case 1:
                        default:
                            $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                    }
                });
        } else if($payment_status=="pending_review_manual"){
            Mail::send('mail/mail_inprocess',
                array('b' => $b,'pending'=>$payment_status),
                function ($m) use($b, $files) {
                    $m->to($b->org_email,$b->org_name)
                        ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                        ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->name);
                    switch($b->dropzone_id){
                        case 2:
                            $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                            $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                            break;
                        case 1:
                        default:
                            $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                    }
                });
        } else {
            Mail::send('mail/mail_success_approved', array('b' => $b,'ps'=>$b->getPayments()),
                function ($m) use($b, $files) {
                    $m->to($b->org_email,$b->org_name)
                        ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                        ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->name);
                    switch($b->dropzone_id){
                        case 2:
                            $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                            $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                            break;
                        case 1:
                        default:
                            $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                    }
                });
        }
    }

    /**
     * MERCADO PAGO OXXO
     */
    public function mercadoPagoOxxo (Request
        $request,
        $b){
        $booking = Booking::find($b);
        if($booking==null){
            return redirect()->back();
        }

        $this->validate($request,
        [
           'amount' => 'numeric'
        ]);

        $description =
            'Reservacion #'.$booking->code;


        $amount = 0;
        if($request->get('amount')!=null){
            $amount = intval($request->get('amount'));
        } else {
            $amount = $booking->customers->count()*$booking->getJump()->desired_deposit;
        }

        $payment_data = array(
            "transaction_amount" => $amount,
            "description" => $description,
            "installments" => 1,
            "payment_method_id" => "oxxo",
            "external_reference" => $booking->code,
            "payer" => array (
                "email" => $booking->org_email
            ),
            "additional_info" => array(
                "payer" => array(
                    "first_name" => $booking->getLeader()->first_name,
                    "last_name" => $booking->getLeader()->last_name
                )
            )
        );

        $payment = $this->_api_context->post("/v1/payments",$payment_data);

        Log::info($booking->code.' '.json_encode($payment));

        $p = new Payment();
        $p->id = $payment["response"]["id"];
        $p->booking_id = $booking->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->transaction_string = 'in_process | '.$payment["response"]["id"];
        $p->type = 'Pago tienda OXXO | '.'MERCADOPAGO';
        $p->concept = 'MERCADOPAGO'.
            ' |$'.$payment["response"]["transaction_amount"].
            ''.$payment["response"]["currency_id"].
            ' | '.$payment["response"]["payment_type_id"].
            ' | '.$payment["response"]["payment_method_id"];
        $p->amount = 0;
        $p->is_verified = false;
        $p->currency = $payment["response"]["currency_id"];
        $p->additional_data = $payment["response"]["transaction_details"]["external_resource_url"];
        $p->save();

        $linkToPay = $p->additional_data;

        Mail::send($booking->getJump()->template_mail.'/7-oxxopay',
            array('b' => $booking,'ps'=>$booking->getPayments(), 'amount'=>$amount, 'link'=>$linkToPay),
            function ($m) use($booking) {
                $m->to($booking->org_email,$booking->org_name)
                    ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                    ->subject('Solicitud de Pago en OXXO de '.$booking->org_name);
            });

        Session::flash('alert-info','Payment request sent!');
        return redirect()->back();
    }

    public function mercadoPagoCheckPaymentMethods($method){
        if($method==null){
            return $this->_api_context->get("/v1/payment_methods");
        }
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
            if(Carbon::now()>=$b->jump_date){
                Session::flash('alert-danger','Código Expirado');
                return redirect()->route('my.booking');
            }
            if($b->promo_id!=null AND $b->jump_date->format('d-m-Y')=='28-08-2017'){
                return view('pages/booking/mybooking/frequentClient/1-frequent')->with('b',$b)->with('dz',$b->dropzone);
            }
            if($b->is_pending){
                return view('pages/booking/mybooking/secondJumps/1-frequent')->with('b',$b)->with('dz',$b->dropzone);
            }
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

    public function myBookingWebCheckIn(Request $request, $code){
        $booking = Booking::where('code',$code)->first();
        if($booking==null) return redirect()->back();

        $pdf = App::make('dompdf.wrapper');

        $pdf->loadView('pdf/restrictions',['b'=>$booking])
            ->setPaper('letter','portrait');

        return $pdf->stream('WebCheckIn-#'.$booking->code.'-'.$booking->org_name.'.pdf');
    }

    public function myBookingPayment (Request $request, $code,$promo=0){
        $b = Booking::where('code',$code)->first();
        if($b==null) {
            Session::flash('alert-danger','Error. Reservación no encontrada');
            return redirect()->back();
        }
        if($promo==1){
            return view('pages/booking/booking_payment_existing')->with('b',$b)->with('promo',1);
        }else{
            return view('pages/booking/booking_payment_existing')->with('b',$b);
        }
    }

    Public function myBookingPaymentDo (Request $request, $idBook,$promo=0)
    {
        $b = Booking::find($idBook);
        if ($b == null) {
            Session::flash('alert-danger', 'Codigo de Reserva Inválida');
            return redirect()->back();
        }

        $jump = Jump::find($b->getJump()->id);
        if ($jump == null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->back();
        }

        if($promo==1 AND $b->promo_id != null){
            $payment = $this->mercadoPagoProcess(
                $request,
                $b->code . ' Complemento de Pago',
                $b->calculoPagarAhora(),
                $request->get('token')
            );
            $payment_status = $this->mercadoPagoValidation($payment);
            $this->methodPaymentProcess($payment,$b);

            if($payment['response']['status']=='approved'){
                $b->deleteReferrals();
                $b->updateCustomersPrice($b->getJump()->desired_price);
            }
        } else {
            $payment = $this->mercadoPagoProcess(
                $request,
                $b->code . ' Pago en Línea',
                $b->getReservationDiff(),
                $request->get('token')
            );
            $payment_status = $this->mercadoPagoValidation($payment);
            $this->methodPaymentProcess($payment,$b);
            $this->mercadoPagoSendMails($b,$payment_status);
        }

        return redirect()->route('my.booking.code',[$b->code]);
    }

    /**
     * NEW BOOKING FREQUENT CLIENT
     */
    public function newBookingFrequentClient (){
        return view('pages/admin/associate/form');
    }

    public function newBookingFrequentClientDo (Request $request){

        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'dropzone' => 'required',
            'phone' => 'required',
            'budget' => 'required',
        ]);

        $dz = Dropzone::find($request->get('dropzone'));
        if($dz==null){
            Session::flash('alert-danger','Zona de Salto Inválida');
            return redirect()->back();
        }

        $jump = $dz->jumps()->first();
        if($jump==null){
            Session::flash('alert-danger','Tipo de Salto Inválida');
            return redirect()->back();
        }

        $jump_date = Carbon::parse('2017-08-28');
        $jump_time = '10:00:00';

        // INICIO New Booking
        $b = new Booking();
        $b->code = str_random(5);
        $b->jump_date = $jump_date;
        $b->jump_time = $jump_time;
        $b->budget = $request->get('budget');
        $b->follow_date = $jump_date->addWeek();
        $b->comments = 'N/A';
        $b->is_confirmed = 3; // Crear usuario onlinebooking
        $b->seller_id = 1;
        $b->promo_id = $dz->getPromoActive()->id;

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
        $b->customers()->save($c,
            [
                'jump_id'=>$jump->id,
                'multimedia_id'=>null,
                'is_leader'=>true,
                'has_jumped'=>false,
                'has_price'=>5000,
                'clave_budget'=>'ASSOCIATE BOOKING',
            ]
        );

        $p = new Payment();
        $p->booking_id = $b->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->type = 'Ingreso de Asociado';
        $p->transaction_string = 'Asociado';
        $p->concept = 'Suscripcion de Asociado';
        $p->amount = 1000;
        $p->currency = 'MXN';
        $p->is_verified = true;
        $p->save();

        $subject = 'Registro de Asociado de '.$b->org_name.' en '.$b->dropzone->name;

        Mail::send('mail/associate_notification',
            array('b' => $b),
            function ($m) use($b,$subject) {
                $m->to($b->org_email,$b->org_name)
                    ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                    ->subject($subject);
            });

        Session::flash('alert-success','Booking #'.$b->code.' Successfully Created');
        return redirect()->route('admin.dz',[$dz->id]);
    }

    public function hasPrice(Request $request, $jump){
        if($request->session()->get('org_payment')=="D")
        {
            if($request->session()->get('ref')!=null){
               return $jump->referral_price;
            } else {
                return $jump->regular_price;
            }
        } else {
            if($request->session()->get('ref')!=null){
                return $jump->referral_price;
            } else {
                return $jump->regular_price;
            }
        }
    }

    public function createOrganizer (Request $request, $b, $jump, $has_price){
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
    }

    public function createGroupCustomers ( Request $request, $b, $jump, $max){
        if($max>1){
            for($i=2;$i<=$max;$i++){
                $has_price = $this->hasPrice(
                        $jump,
                        $request->session()->get('paym_pax'.$i),
                        $request->session()->get('ref')
                        );

                $c = new Customer();
                $c->first_name = $request->session()->get('name_pax'.$i);
                $c->last_name =  $request->session()->get('last_pax'.$i);
                $c->email = ' ';
                $c->phone = ' ';
                $c->phone_work = ' ';
                $c->phone_mobile = ' ';
                $b->customers()->save($c,
                    [
                        'jump_id'=>$jump->id,
                        'multimedia_id'=>null,
                        'is_leader'=>false,
                        'has_jumped'=>false,
                        'has_price'=>$has_price,
                        'clave_budget'=>'ONLINE BOOKING',
                    ]);
            }
        }
    }

    public function hasPrice($jump, $pay_pax, $ref){
        $has_price = $jump->regular_price;
        if($pay_pax=="D"){
            if($ref!=null){
                $has_price = $jump->referral_price;
            } else {
                $has_price = $jump->regular_price;
            }
        }else{
            if($ref!=null){
                $has_price = $jump->referral_price;
            } else {
                $has_price = $jump->regular_price;
            }
        }

        return $has_price;
    }

    public function checkInBookingReferrals(Request $request, $b, $max){
        if($b->promo_id==1 AND  $b->getReservationDiff()!=0){
            if($b->customers()->count()>1){
                for($i=2;$i<=$max;$i++){
                    $cpay = new Payment();
                    $cpay->booking_id = $b->id;
                    $cpay->created_at = Carbon::now();
                    $cpay->transaction_string = $request->session()->get('name_pax'.$i).' '.$request->session()->get('last_pax'.$i);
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

    public function checkParentBookingReferral(Request $request, $b, $max, $ref){
        if($ref!=null){
            $referral = Booking::where('code',$ref)->first();
            if($referral!=null){
                $newRef = new Referral();
                $newRef->code = $referral->code.'_'.$b->code;
                $newRef->referredBy_code = $referral->code;
                $newRef->referredBy_id = $referral->id;
                $newRef->taken_flag = ($payment['status']=='completed') ? true : false;
                $newRef->taken_booking_code = $b->code;
                $newRef->taken_booking_id = $b->id;
                $newRef->date = Carbon::now('America/Mexico_City');
                $newRef->is_confirmed = true;
                $newRef->amount = $referral->promotion->promo_amount;
                $newRef->save();

                // Referral Benefit

                if($payment['status']=='completed'){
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

                    Mail::send('mail/referral_addition',
                        array('b' => $b,'ref' => $referral),
                        function ($m) use($b,$referral) {
                            $m->to($referral->org_email,$referral->org_name)
                                ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                                ->subject(''.$b->org_name.' ha aceptado tu Invitación en '.$b->dropzone->name);
                    });
                }
            }
        }
    }

    public function openPaySendMails($b){

        $files = [
                [
                    "pdf/SKYDIVE_CUAUTLA-min.pdf",
                    "Skydive_Cuautla.pdf",
                    "application/pdf"
                ],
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
            'mail/mail_success_approved',
            array('b' => $b,'ps'=>$b->getPayments()),
            function ($m) use ($b, $files) {
                $m->to($b->org_email,$b->org_name)
                    ->bcc('info@skydivecuautla.com','info@skydivecuautla.com')
                    ->subject('Confirmación de Reservación de '.$b->org_name.' en '.$b->dropzone->name);
                
                switch($b->dropzone_id){
                    case 2:
                        $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                        $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                        break;
                    case 1:
                    default:
                        $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                }
            });
    }

} // END CLASS

