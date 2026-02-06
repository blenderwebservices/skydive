<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Customer;
use App\Dropzone;
use App\Jump;
use App\Payment;
use App\Referral;
//use App\SmsService;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

use App\Http\Controllers\DefaultSettings;

use ChannelLog;
use Mockery\Exception;
use Openpay;

class OnlineBooking extends Controller
{
    const COMMERCE_ID = 'mk7e0z5xras6v7qblvuo';
    const PRIVATE_KEY = 'sk_fba3283cafdc43b8be0e024fae43b3d1';
    private $_api_context;
    private $_openpay;

    public function __construct()
    {
        require_once base_path('vendor/mercadopago/sdk/lib/mercadopago.php');
        $this->_api_context = new \MP(
            'APP_USR-5362752873498941-101315-7cc3466f96c5c19ee1580a39efe0c944__LD_LB__-62988176' //Access Token
        );

        // // PRODUCTION MODE CREDENTIALS HARCODED?
        // $this->_openpay = \Openpay::getInstance('m2ebhc55gei4camqqsmp', 'sk_fba3283cafdc43b8be0e024fae43b3d1');
        // $prodMode = true;

        // SANDBOX MODE CREDENTIALS HARCODED?
        $this->_openpay = \Openpay::getInstance('mk7e0z5xras6v7qblvuo', 'sk_dfb8342ae7624e37bb885bab1902d5e1');
        $prodMode = false;

        \Openpay::setProductionMode($prodMode);
    }

    public function selectionDropzone()
    {
        return view('pages/booking/dropzone');
    }
    public function selectionJump(Request $request, $iDz, $ref = null)
    {
        $dropzone = Dropzone::find($iDz);
        if ($dropzone == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->route('home');
        }

        $budgetPriceConfig = $dropzone->getConfigByName('CustomBudgetPrices');
        $budgetPriceOptions = ($budgetPriceConfig != null) ? json_decode($budgetPriceConfig->options) : DefaultSettings::budgetPriceOptions();

        $viewToReturn = view('pages/booking/selection');
        $viewToReturn->with('dz', $dropzone);
        $viewToReturn->with('budgetCustomPrice', null);

        if ($ref != null) {
            $request->session()->put('ref', $ref);

            $booking = Booking::where('code', $ref)->first();
            if ($booking == null) {
                Session::flash('alert-danger', 'Código de Referencia Inválido');
                $viewToReturn->with('code', 'INVALIDO');
            } else {
                $viewToReturn->with('ref', $booking);
            }

            if (Carbon::now()->gte($booking->jump_date->setTime(0, 0, 0))) { // Fuera de Fecha / Invitación Expirada
                $viewToReturn->with('code', 'EXPIRADO');
                $viewToReturn->with('ref', $booking);
            }

            if ($booking->getReservationDiff() == 0) { // Enviar a Objetivo Cumplido
                $viewToReturn->with('code', 'CUMPLIDO');
                $viewToReturn->with('ref', $booking);
            }

            foreach ($budgetPriceOptions as $bpOption) {
                if ($bpOption->budgetType == $booking->budget) {
                    $viewToReturn->with('budgetCustomPrice', $bpOption->customPrice);
                }
            }
        }

        return $viewToReturn;
    }
    public function selectionPax(Request $request, $iDz, $iDj)
    {
        $dz = Dropzone::find($iDz);
        if ($dz == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->route('online.step.zero');
        }

        $jp = Jump::find($iDj);
        if ($dz == null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->route('online.step.zero');
        }

        $request->session()->put('dz', $iDz);
        $request->session()->put('jump', $iDj);

        if ($request->session()->get('ref') != null) {
            $b = Booking::where('code', $request->session()->get('ref'))->first();
            return view('pages/booking/pax')
                ->with('ref', $b)
                ->with('dz', $dz)
                ->with('jp', $jp);
        }
        return view('pages/booking/pax')
            ->with('dz', $dz)
            ->with('jp', $jp);
    }
    public function selectionPaxPost(Request $request, $iDz, $iDj)
    {
        $dz = Dropzone::find($iDz);
        if ($dz == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->back();
        }

        $jp = Jump::find($iDj);

        if ($dz == null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->back();
        }

        $this->validate($request, [
            'pax' => 'required|numeric',
        ]);

        $pax = $request->get('pax');

        $request->session()->put('people', $pax);

        if ($request->session()->get('ref') != null) {
            $b = Booking::where('code', $request->session()->get('ref'))->first();
            return view('pages/booking/calendar')
                ->with('ref', $b)
                ->with('dz', $dz)
                ->with('jp', $jp);
        }

        return view('pages/booking/calendar')
            ->with('dz', $dz)
            ->with('jp', $jp);
    }

    public function calculateTotalBasedOnBudget($people, $originalJumpPrice, $budgetPriceOptions, $refCode)
    {
        if ($refCode == null) {
            return (object)array(
                'each' => $originalJumpPrice,
                'total' => $originalJumpPrice * $people
            );
        }

        $referral = Booking::where('code', $refCode)->first();

        foreach ($budgetPriceOptions as $bpOption) {
            if ($bpOption->budgetType == $referral->budget) {
                return (object)array(
                    'each' => $bpOption->customPrice,
                    'total' => $bpOption->customPrice * $people
                );
            }
        }
    }

    public function paymentDo(Request $request, $iDz)
    {

        // Checks if it's Valid Dropzone
        $dz = Dropzone::find($iDz);
        if ($dz == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->back();
        }

        // Checks if it's a valid jump type
        $jump = Jump::find($request->session()->get('jump_id'));
        if ($dz == null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->back();
        }

        // Checks if the reservation already has a code
        $code = $request->session()->get('code');
        if ($code == null) {
            Session::flash('alert-danger', 'Error');
            return redirect()->back();
        }

        // Checks if Code is Already been Used
        if ($this->codeAlreadyUsed($code)) {
            do {
                $code = str_random(5);
            } while ($this->codeAlreadyUsed($code));
        }

        // Validate Token & Device Session ID
        $this->validate($request, [
            'device_session_id' => 'required',
            'token_id' => 'required',
            'cardholderName' => 'required',
            'paymentSelection' => 'required',
            'paymentPlanCard' => 'required',
            'paymentPlan_amex' => 'required',
            'paymentPlan_visa-master' => 'required',
        ]);

        $dropzone = Dropzone::find($request->session()->get('dropzone'));

        $config = $dropzone->getConfigByName('CustomMSIPrices');
        $configOptions = ($config != null) ? json_decode($config->options) : DefaultSettings::onlineMsiOptions();
        $budgetPriceConfig = $dropzone->getConfigByName('CustomBudgetPrices');
        $budgetPriceOptions = ($budgetPriceConfig != null) ? json_decode($budgetPriceConfig->options) : DefaultSettings::budgetPriceOptions();

        $paymentSelection = $request->get('paymentSelection'); // either "TOTAL" or "DEPOSIT"
        $paymentPlanCard = $request->get('paymentPlanCard'); // either "amex" or "visa-master"
        $selectedPaymentPlan = $request->get($paymentPlanCard);

        // ie [{payments: 1, extraFee: 0.10}... etc]
        $msiOptions = $this->getMSIOptions($paymentPlanCard, $configOptions);

        $jump_date = Carbon::parse($request->session()->get('jump_date'));
        $jump_time = $request->session()->get('jump_time');
        $people = $request->session()->get('people');
        $has_ref = $request->session()->get('ref');

        $deposit = $jump->online_deposit * $people;
        // total = {each: 'individual customer price', booking: 'full booking amount'}
        $jumpPrice = $this->calculateTotalBasedOnBudget($people, $jump->desired_price, $budgetPriceOptions, $has_ref);

        $totalArray = $this->calculateTotalAmount(
            $jump->type,
            $deposit,
            $jumpPrice->total,
            $paymentSelection,
            $msiOptions,
            $selectedPaymentPlan
        );
        /*
         * OpenPay process
         */

        // Creates Customer for the Transaction
        $customer = $this->createOpenpayCustomer(
            $request->session()->get('org_firstname'),
            $request->session()->get('org_lastname'),
            $request->session()->get('org_phone'),
            $request->session()->get('org_email')
        );

        // Process the payment with openpay API
        $payment = $this->openPayProcess(
            $request,
            $customer,
            $people . " x " . $jump->description . " (Reserva #" . $code . ")",
            $totalArray->total,
            $selectedPaymentPlan
        );

        // Check Payment Status
        $payment_is_valid = $this->openPayValidation($payment);
        if ($payment_is_valid) {
            $booking = $this->createOnlineBooking($request, $dz, $code, $jump_date, $jump_time);

            $this->createOrganizer($request, $booking, $jump, $jumpPrice->each);

            $this->createGroupCustomers($request, $booking, $jump, $people, $jumpPrice->each);

            $this->saveBookingPayment($payment, $booking, $totalArray, $paymentSelection);

            // There is no more benefit for In-Booking Referrals
            //$this->checkInBookingReferrals($request, $booking, $people);

            $this->checkParentBookingReferral($booking, $has_ref);

            $this->openPaySendMails($booking);

            // SMS messaging disabled for now
            //$this->sendOnlineBookingSMS($request->session()->get('org_phone'),$dz,$booking,$jump_date,$jump_time);

            $request->session()->flush();

            Session::flash('alert alert-success', 'Tu Reservación fue Procesada Satisfactoriamente!');
            Session::flash('alert alert-info', 'Estado del Pago: ' . $payment->status);
            return redirect()->route('online.step.seven', [$booking->dropzone->id, $booking->code]);
        } else {
            return redirect()->back();
        }
    }

    public function selectionDate()
    {
    }
    public function selectionNames()
    {
    }
    public function selectionTerms()
    {
    }
    public function selectionPayment()
    {
    }
    public function paymentSuccess(Request $request, $iDz, $code)
    {
        $dz = Dropzone::find($iDz);
        if ($dz == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->back();
        }
        $b = $dz->bookings()->where('code', $code)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'Zona de Salto Inválida');
            return redirect()->back();
        }
        return view('pages/booking/booking_success')->with('dz', $dz)->with('b', $b);
    }

    public function handleOpenpayWebhook(Request $request)
    {
    }

    public function receivePayment(Request $request)
    {

        if ($request->get('type') != null and $request->get('data') != null) {
            $type = $request->get('type');
            $data = $request->get('data');

            if (count($request->json()->all())) {
                $json = $request->json()->all();
            }

            Mail::raw(
                'NEW PAYMENT: \n | ID:' . $json['id']
                    . ' | Live_mode: ' . $json['live_mode']
                    . ' | TYPE:' . $json['type']
                    . ' | ACTION: ' . $json['action']
                    . ' | DATA-ID:' . $json['data']['id']
                    . ' | DATE_CREATED: ' . $json['date_created']
                    . ' ||| FULL STRING: ' . implode($data),
                function ($m) use ($json) {
                    $m->to('webmaster@skydivecuautla.com')
                        ->subject('Payment Received #' . $json['id']);
                }
            );

            if ($json['type'] == 'payment') { // IF THE TRANSACTION IS A PAYMENT
                $payment = $this->_api_context->get('/v1/payments/' . $json['data']['id']); // GETS THE PAYMENT

                if ($payment["status"] == 200) { // GOT THE PAYMENT SUCCESSFULLY
                    $code = $payment['response']['external_reference'];

                    if (Payment::find($payment["response"]["id"]) != null) {
                        $p = Payment::find($payment["response"]["id"]);
                    } else {
                        $p = new Payment();
                        $p->id = $payment["response"]["id"];
                    }

                    if (Booking::where('code', 'LIKE', $code)->whereNull('deleted_at')->first() != null) {
                        $b = Booking::where('code', 'LIKE', $code)->whereNull('deleted_at')->first();
                        $p->booking_id = $b->id;
                    }

                    $p->created_at = Carbon::now();
                    $p->transaction_string = $payment['response']['status'] . ' | ' . $payment["response"]["id"];
                    $p->concept = $payment["response"]["statement_descriptor"] .
                        ' | ' . $payment["response"]["payment_type_id"] .
                        ' | ' . $payment["response"]["payment_method_id"] .
                        ' | ' . $payment["response"]["transaction_amount"];
                    $p->type = 'Pago en Linea | ' . $payment["response"]["statement_descriptor"];
                    $p->amount = $payment["response"]["transaction_amount"];
                    $p->currency = $payment["response"]["currency_id"];
                    $p->additional_data = json_encode($payment);
                    $p->is_verified = false;

                    if (Payment::find($payment["response"]["id"]) != null) {
                        $p->update();
                    } else {
                        $p->save();
                    }

                    if ($payment['response']['status'] == 'approved') { // CHECKS THE PAYMENT APPROVAL
                        $p->is_verified = true;
                        $p->update();
                        $template = 'mail/mail_success_approved';
                    } else if ($payment['response']['status'] == 'in_process') { // PAYMENT IS IN PROCESS OF APPROVAL OR REJECTION
                        $p->is_verified = false;
                        $p->update();
                        $template = 'mail/mail_inprocess';
                    } else if ($payment['response']['status'] == 'rejected') { // PAYMENT IS NOT APPROVED
                        $p->is_verified = false;
                        $p->amount = 0;
                        $p->update();
                        $template = 'mail/mail_rejected';
                    }

                    if ($b != null) { // CHECK THAT A BOOKING EXISTS
                        $this->checkConfirmationStatus($b);
                        Mail::send(
                            $template,
                            array('b' => $b, 'ps' => $b->getPayments()),
                            function ($m) use ($b) {
                                $m->to($b->org_email, $b->org_name)
                                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                                    ->subject($b->dropzone->description . ' ' . $b->org_name);
                            }
                        );
                    } else { // DIDN'T FIND A BOOKING
                        Mail::raw(
                            $p->additional_data,
                            function ($m) use ($b) {
                                $m->to('webmaster@skydivecuautla.com')
                                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                                    ->subject();
                            }
                        );
                    }
                    return response('OK', 200);
                } else { // DID NOT GET THE PAYMENT
                    return response('OK', 200);
                }
            }
            // SEND EMAIL
            return response('OK', 200);
        } else {  // TYPE AND DATA ARE EMPTY
            return response(400);
        }
    }

    public function checkConfirmationStatus($booking)
    {
        if ($booking->getPaymentsTotal() >= $booking->getDepositTotal()) {
            $booking->is_confirmed = 3;
        } else {
            if ($booking->getPaymentsTotal() >= ($booking->getDepositTotal() / 2)) {
                $booking->is_confirmed = 2;
            } else {
                if ($booking->getPaymentsTotal() > 0) {
                    $booking->is_confirmed = 1;
                } else {
                    $booking->is_confirmed = 0;
                }
            }
        }
        $booking->save();
    }

    /**
     * OpenPay Methods
     */

    public function createOpenpayCustomer($name, $last, $phone, $email)
    {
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
        $amount,
        $payments = 1
    ) {

        $token = $request->get('token_id');
        $device_session_id = $request->get('device_session_id');
        $charge = null;
        try {
            if ($payments == 1) {
                $chargeData = array(
                    'method' => 'card',
                    'source_id' => $token,
                    'amount' => (float)$amount,
                    'description' => $description,
                    'device_session_id' => $device_session_id,
                    'customer' => $customer,
                );
            } else {
                $paymentPlan = array(
                    'payments' => $payments,
                );
                $chargeData = array(
                    'method' => 'card',
                    'source_id' => $token,
                    'amount' => (float)$amount,
                    'description' => $description,
                    'device_session_id' => $device_session_id,
                    'customer' => $customer,
                    'payment_plan' => $paymentPlan,
                );
            }
            $charge = $this->_openpay->charges->create($chargeData);
        } catch (\OpenpayApiTransactionError $e) {
            Session::flash('alert-danger', $e->getdescription());
            Log::error($e->getdescription());
        } catch (\OpenpayApiRequestError $e) {
            Session::flash('alert-danger', $e->getdescription());
            Log::error($e->getdescription());
        } catch (\OpenpayApiConnectionError $e) {
            Session::flash('alert-danger', $e->getdescription());
            Log::error($e->getdescription());
        } catch (\OpenpayApiAuthError $e) {
            Session::flash('alert-danger', $e->getdescription());
            Log::error($e->getdescription());
        } catch (\OpenpayApiError $e) {
            Session::flash('alert-danger', $e->getdescription());
            Log::error($e->getdescription());
        } catch (Exception $e) {
            Session::flash('alert-danger', $e->getdescription());
            Log::error($e->getdescription());
        }

        return $charge;
    }


    /**
     * Mercado Pago
     */
    public function mercadoPagoProcess(
        $request,
        $description,
        $total_payment,
        $card_token
    ) {

        $payment_data = array(
            "transaction_amount" => $total_payment,
            "token" => $card_token,
            "description" => $description,
            "installments" => 1,
            "payment_method_id" => $request->get('paymentMethodId'),
            "external_reference" => $request->session()->get('code'),
            "payer" => array(
                "email" => $request->get('email')
            ),
            "additional_info" => array(
                "payer" => array(
                    "first_name" => $request->session()->get('org_firstname'),
                    "last_name" => $request->session()->get('org_lastname')
                )
            )
        );

        return $this->_api_context->post("/v1/payments", $payment_data);
    }
    public function openPayValidation($payment)
    {
        if ($payment == null) {
            return false;
        }
        if ($payment->status == 'completed') {
            return true;
        } else {
            Session::flash('alert-danger', json_encode($payment));
            return false;
        }
    }
    public function mercadoPagoValidation($payment)
    {
        if ($payment['status'] == 201) {
            $payment_status = null;
            switch ($payment['response']['status']) {
                case "approved":
                    if ($payment['response']['status_detail'] == "accredited") {
                        $payment_status = 'accredited';
                    }
                    break;
                case "in_process":
                    if ($payment['response']['status_detail'] == "pending_contingency") {
                        $payment_status = 'pending_contingency';
                    } else if ($payment['response']['status_detail'] == "pending_review_manual") {
                        $payment_status = 'pending_review_manual';
                    }
                    break;
                case "rejected":
                    switch ($payment['response']['status_detail']) {
                        case "cc_rejected_bad_filled_card_number":
                            Session::flash('alert-danger', 'Pago Rechazado: Revisa el número de tarjeta.');
                            return null;
                        case "cc_rejected_bad_filled_date":
                            Session::flash('alert-danger', 'Pago Rechazado: Revisa la fecha de vencimiento.');
                            return null;
                        case "cc_rejected_bad_filled_other":
                            Session::flash('alert-danger', 'Pago Rechazado: Revisa los datos.');
                            return null;
                        case "cc_rejected_bad_filled_security_code":
                            Session::flash('alert-danger', 'Pago Rechazado: Revisa el código de seguridad.');
                            return null;
                        case "cc_rejected_blacklist":
                            Session::flash('alert-danger', 'Pago Rechazado: No pudimos procesar tu pago.');
                            return null;
                        case "cc_rejected_call_for_authorize":
                            Session::flash('alert-danger', 'Pago Rechazado: Debes autorizar ante ' . $payment['response']['payment_method_id'] . ' el pago de ' . $payment['response']['transaction_amount'] . ' a MercadoPago');
                            return null;
                        case "cc_rejected_card_disabled":
                            Session::flash('alert-danger', 'Pago Rechazado: Llama a ' . $payment['response']['payment_method_id'] . ' para que active tu tarjeta. El teléfono está al dorso de tu tarjeta.');
                            return null;
                        case "cc_rejected_card_error":
                            Session::flash('alert-danger', 'Pago Rechazado: No pudimos procesar tu pago.');
                            return null;
                        case "cc_rejected_duplicated_payment":
                            Session::flash('alert-danger', 'Pago Rechazado: Ya hiciste un pago por ese valor. Si necesitas volver a pagar usa otra tarjeta u otro medio de pago.');
                            return null;
                        case "cc_rejected_high_risk":
                            Session::flash('alert-danger', 'Pago Rechazado: Ya hiciste un pago por ese valor. Si necesitas volver a pagar usa otra tarjeta u otro medio de pago.');
                            return null;
                        case "cc_rejected_insufficient_amount":
                            Session::flash('alert-danger', 'Pago Rechazado: Fondos Insuficientes.');
                            return null;
                        case "cc_rejected_invalid_installments":
                            Session::flash('alert-danger', 'Pago Rechazado: ' . $payment['response']['payment_method_id'] . ' no procesa pagos en ' . $payment['response']['additional_info']['installments'] . ' cuotas.');
                            return null;
                        case "cc_rejected_max_attempts":
                            Session::flash('alert-danger', 'Pago Rechazado: Llegaste al límite de intentos permitidos. Elige otra tarjeta u otro medio de pago.');
                            return null;
                        case "cc_rejected_other_reason":
                            Session::flash('alert-danger', 'Pago Rechazado: ' . $payment['response']['payment_method_id'] . ' no procesó el pago.');
                            return null;
                        default:
                            Session::flash('alert-danger', 'Pago Rechazado: Por razones desconocidas no pudimos procesar tu pago.');
                            return null;
                    }
                    break;
                default:
                    Session::flash('alert-danger', 'Hubo un error al procesar tu pago, por favor verifica tus datos.');
                    return null;
            }
        } else {
            Session::flash('alert alert-danger', 'Error con la tarjeta o datos, por favor revise todos los datos, o intente con otra tarjeta.');
            return null;
        }
        return $payment_status;
    }

    public function updateCustomerPricesToMSIPrice($booking, $msiPrice)
    {
        foreach ($booking->customers as $c) {
            if ($c->pivot->has_price != $msiPrice) {
                $c->pivot->has_price = $msiPrice;
                $c->pivot->update();
            }
        }
    }

    public function saveBookingPayment($payment, $booking, $paymentObject = null, $selection = null)
    {
        $paymentConcept = '';
        $paymentPlan = null;
        $cardDetails = $this->getCardData($payment->card);

        if ($payment != null) {
            if ($payment->payment_plan != null
                && (($selection == null) || $paymentObject != null)
            ) {
                $paymentConcept = $payment->transaction_type . ' - ' . $payment->payment_plan->payments . ' MSI - ' . $payment->method . ' (' . $payment->card->brand . ')';
                $paymentPlan = json_encode($payment->payment_plan);
            } else {
                $paymentConcept = $payment->transaction_type . ' - ' . $payment->method . ' (' . $payment->card->brand . ')';
            }
        }

        $amount = $payment->amount;
        if ($selection != null) {
            $amount = ($selection == 'DEPOSIT') ? $booking->getDepositTotal() : $booking->getReservationDiff();
        }

        $p = new Payment();
        $p->booking_id = $booking->id;
        $p->openpay_trans_id = $payment->id;
        $p->additional_data = $cardDetails;
        $p->payment_plan = $paymentPlan;
        $p->created_at = Carbon::parse($payment->creation_date);
        $p->transaction_string = $payment->status;
        $p->type = 'OPENPAY | ' . $payment->authorization;
        $p->concept = $paymentConcept;
        $p->amount = ($paymentObject != null) ? $paymentObject->originalAmount : $amount;
        $p->receipt_amount = ($paymentObject != null) ? $paymentObject->total : $payment->amount;
        $p->currency = $payment->currency;
        $p->is_verified = true;
        $p->is_conciliated = false;

        $booking->is_confirmed = 3;
        $booking->update();
        $p->save();
    }

    public function methodPaymentProcess($payment, $booking)
    {
        $p = new Payment();
        $p->id = $payment["response"]["id"];
        $p->booking_id = $booking->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->transaction_string = $payment['response']['status'] . ' | ' . $payment["response"]["id"];
        $p->type = 'Pago en Linea | ' . 'MERCADOPAGO';

        if ($payment['response']['status'] == 'approved') {
            $p->concept = 'MERCADOPAGO' .
                ' | ' . $payment["response"]["payment_type_id"] .
                ' | ' . $payment["response"]["payment_method_id"];
            $p->amount = $payment["response"]["transaction_amount"];
            $p->is_verified = true;
            $booking->is_confirmed = 3;
        } else {
            $p->concept = 'MERCADOPAGO' .
                ' |$' . $payment["response"]["transaction_amount"] .
                '' . $payment["response"]["currency_id"] .
                ' | ' . $payment["response"]["payment_type_id"] .
                ' | ' . $payment["response"]["payment_method_id"];
            $p->amount = 0;
            $p->is_verified = false;
            $booking->is_confirmed = 2;
        }
        $booking->update();
        $p->currency = $payment["response"]["currency_id"];
        $p->additional_data = json_encode($payment);

        $p->save();
    }
    public function mercadoPagoSendMails($booking, $payment_status)
    {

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

        if ($payment_status == "pending_contingency") {
            Mail::send(
                'mail/mail_inprocess',
                array('b' => $booking, 'pending' => $payment_status),
                function ($m) use ($booking, $files) {
                    $m->to($booking->org_email, $booking->org_name)
                        ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                        ->subject('Confirmación de Reservación de ' . $booking->org_name . ' en ' . $booking->dropzone->name);
                    switch ($booking->dropzone_id) {
                        case 2:
                            $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                            $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                            break;
                        case 1:
                        default:
                            $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                    }
                }
            );
        } else if ($payment_status == "pending_review_manual") {
            Mail::send(
                'mail/mail_inprocess',
                array('b' => $booking, 'pending' => $payment_status),
                function ($m) use ($booking, $files) {
                    $m->to($booking->org_email, $booking->org_name)
                        ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                        ->subject('Confirmación de Reservación de ' . $booking->org_name . ' en ' . $booking->dropzone->name);
                    switch ($booking->dropzone_id) {
                        case 2:
                            $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                            $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                            break;
                        case 1:
                        default:
                            $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                    }
                }
            );
        } else {
            Mail::send(
                'mail/mail_success_approved',
                array('b' => $booking, 'ps' => $booking->getPayments()),
                function ($m) use ($booking, $files) {
                    $m->to($booking->org_email, $booking->org_name)
                        ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                        ->subject('Confirmación de Reservación de ' . $booking->org_name . ' en ' . $booking->dropzone->name);
                    switch ($booking->dropzone_id) {
                        case 2:
                            $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                            $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                            break;
                        case 1:
                        default:
                            $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                    }
                }
            );
        }
    }

    public function getCardData($card)
    {
        return json_encode(
            array(
                "type" => $card->type,
                "brand" => $card->brand,
                "address" => $card->address,
                "card_number" => $card->card_number,
                "holder_name" => $card->holder_name,
                "expiration_year" => $card->expiration_year,
                "expiration_month" => $card->expiration_month,
                "bank_name" => $card->bank_name,
                "bank_code" => $card->bank_code,
            )
        );
    }
    /**
     * MERCADO PAGO OXXO
     */
    public function mercadoPagoOxxo(
        Request
        $request,
        $bookingId
    ) {
        $booking = Booking::find($bookingId);
        if ($booking == null) {
            return redirect()->back();
        }

        $this->validate(
            $request,
            [
                'amount' => 'numeric'
            ]
        );

        $description =
            'Reservacion #' . $booking->code;


        $amount = 0;
        if ($request->get('amount') != null) {
            $amount = intval($request->get('amount'));
        } else {
            $amount = $booking->customers->count() * $booking->getJump()->desired_deposit;
        }

        $payment_data = array(
            "transaction_amount" => $amount,
            "description" => $description,
            "installments" => 1,
            "payment_method_id" => "oxxo",
            "external_reference" => $booking->code,
            "payer" => array(
                "email" => $booking->org_email
            ),
            "additional_info" => array(
                "payer" => array(
                    "first_name" => $booking->getLeader()->first_name,
                    "last_name" => $booking->getLeader()->last_name
                )
            )
        );

        $payment = $this->_api_context->post("/v1/payments", $payment_data);

        $p = new Payment();
        $p->id = $payment["response"]["id"];
        $p->booking_id = $booking->id;
        $p->created_at = Carbon::now('America/Mexico_City');
        $p->transaction_string = 'in_process | ' . $payment["response"]["id"];
        $p->type = 'Pago tienda OXXO | ' . 'MERCADOPAGO';
        $p->concept = 'MERCADOPAGO' .
            ' |$' . $payment["response"]["transaction_amount"] .
            '' . $payment["response"]["currency_id"] .
            ' | ' . $payment["response"]["payment_type_id"] .
            ' | ' . $payment["response"]["payment_method_id"];
        $p->amount = 0;
        $p->is_verified = false;
        $p->currency = $payment["response"]["currency_id"];
        $p->additional_data = $payment["response"]["transaction_details"]["external_resource_url"];
        $p->save();

        $linkToPay = $p->additional_data;

        Mail::send(
            $booking->getJump()->template_mail . '/7-oxxopay',
            array('b' => $booking, 'ps' => $booking->getPayments(), 'amount' => $amount, 'link' => $linkToPay),
            function ($m) use ($booking) {
                $m->to($booking->org_email, $booking->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject('Solicitud de Pago en OXXO de ' . $booking->org_name);
            }
        );

        Session::flash('alert-info', 'Payment request sent!');
        return redirect()->back();
    }
    public function mercadoPagoCheckPaymentMethods($method)
    {
        if ($method == null) {
            return $this->_api_context->get("/v1/payment_methods");
        }
    }

    /**
     * My BOOKING
     */
    public function myBooking()
    {
        return view('pages/booking/mybooking/1-code');
    }

    public function myBookingDo(Request $request)
    {
        $this->validate($request, [
            'code' => 'required|max:255'
        ]);
        $code = $request->get('code');
        $booking = Booking::where('code', 'LIKE', $code)->first();

        if ($booking != null) {
            return redirect()->route('my.booking.code', [$booking->code]);
        } else {
            Session::flash('alert-danger', 'Código no Válido');
            return redirect()->back();
        }
    }

    public function myBookingInfo($code)
    {
        $booking = Booking::where('code', 'LIKE', $code)->first();
        if ($booking != null) {
            if (Carbon::now() >= $booking->jump_date) {
                Session::flash('alert-danger', 'Código Expirado');
                return redirect()->route('my.booking');
            }
            if ($booking->promo_id != null and $booking->jump_date->format('d-m-Y') == '07-05-2030') {
                return view('pages/booking/mybooking/frequentClient/1-frequent')->with('b', $booking)->with('dz', $booking->dropzone);
            }
            if ($booking->is_pending) {
                return view('pages/booking/mybooking/secondJumps/1-frequent')->with('b', $booking)->with('dz', $booking->dropzone);
            }
            return view('pages/booking/mybooking/3-referral')->with('b', $booking)->with('dz', $booking->dropzone);
        } else {
            Session::flash('alert-danger', 'Código no Válido');
            return redirect()->route('my.booking');
        }
    }

    public function myBookingInfoConfirm(Request $request, $code)
    {
        $b = Booking::where('code', 'LIKE', $code)->first();
        if ($b != null) {
            if ($b->is_confirmed == 1 or $b->is_confirmed == 0) {
                $b->is_confirmed = 2;
            }
            $b->update();
            return redirect()->route('my.booking.code', [$b->code]);
        } else {
            Session::flash('alert-danger', 'Código no Válido');
            return redirect()->route('my.booking');
        }
    }

    public function myBookingWebCheckIn(Request $request, $code)
    {
        $booking = Booking::where('code', $code)->first();
        if ($booking == null) {
            return redirect()->back();
        }

        $pdf = App::make('dompdf.wrapper');

        $pdf->loadView('pdf/restrictions', ['b' => $booking])
            ->setPaper('letter', 'portrait');

        return $pdf->stream('WebCheckIn-#' . $booking->code . '-' . $booking->org_name . '.pdf');
    }

    public function myBookingPayment(Request $request, $code, $promo = 0)
    {
        $booking = Booking::where('code', $code)->first();
        $config = $booking->dropzone->getConfigByName('CustomMSIPrices');
        $paymentLimit = $booking->dropzone->getConfigByName('OpenPayAmountLimit');

        if ($booking == null) {
            Session::flash('alert-danger', 'Error. Reservación no encontrada');
            return redirect()->back();
        }

        $viewToReturn = view('pages/booking/booking_payment_existing')
            ->with('b', $booking)
            ->with('total', $booking->getDepositOrFullAmount());

        if ($promo == 1) {
            $viewToReturn->with('promo', 1);
        }

        $viewToReturn->with('options', ($config != null) ? json_decode($config->options) : DefaultSettings::onlineMsiOptions());
        $viewToReturn->with('maxPaymentLimit', ($paymentLimit != null) ? json_decode($paymentLimit->options)->maxAmount : DefaultSettings::ONLINE_PAYMENT_MAX_AMOUNT);
        $viewToReturn->with('minPaymentLimit', ($paymentLimit != null) ? json_decode($paymentLimit->options)->minAmount : DefaultSettings::ONLINE_PAYMENT_MIN_AMOUNT);

        return $viewToReturn;
    }

    public function getMSIOptions($paymentPlanCard, $decodedOptions)
    {
        $filteredOptions = [];

        $extraFeePercentage = 0.0;
        foreach ($decodedOptions as $option) {
            if (strpos($paymentPlanCard, $option->cardType) > -1) {
                array_push($filteredOptions, $option);
            }
        }

        return $filteredOptions[0]->paymentType;
    }

    public function calculateTotalAmount($jumpType, $deposit, $total, $paymentSelection, $paymentOptions, $selectedPaymentPlan)
    {
        $extraFeePercentage = 0.0;
        foreach ($paymentOptions as $option) {
            if ($option->payments == $selectedPaymentPlan) {
                $extraFeePercentage = $option->extraFeePercentage;
            }
        }

        $originalAmount = ($paymentSelection == 'TOTAL') ? $total : $deposit;

        $extraFeeAmount = 0;

        // TO OVERRIDE THE TJUMP 5% IN THE ORIGINAL AMOUNT. AFTER THE CALCULATIONS
        if ($jumpType == 'T-JUMP') {
            $extraFeeAmount = $originalAmount * 0.05;
        }

        $extraFeeAmount = $originalAmount * $extraFeePercentage;
        $total = $originalAmount + $extraFeeAmount;

        $computedAmounts = (object)array(
            'originalAmount' => $originalAmount,
            'extraFeeAmount' => $extraFeeAmount,
            'total' => $total,
        );

        return $computedAmounts;
    }

    public function myBookingPaymentDo(Request $request, $idBook, $promo = 0)
    {
        $booking = Booking::find($idBook);
        if ($booking == null) {
            Session::flash('alert-danger', 'Codigo de Reserva Inválida');
            return redirect()->back();
        }

        $jump = Jump::find($booking->getJump()->id);
        if ($jump == null) {
            Session::flash('alert-danger', 'Tipo de Salto Inválida');
            return redirect()->back();
        }

        // Validate Token & Device Session ID
        $this->validate($request, [
            'device_session_id' => 'required',
            'token_id' => 'required',
            'cardholderName' => 'required',
            'paymentSelection' => 'required',
            'paymentPlanCard' => 'required',
            'paymentPlan_amex' => 'required',
            'paymentPlan_visa-master' => 'required',
        ]);

        $config = $booking->dropzone->getConfigByName('CustomMSIPrices');
        $configOptions = ($config != null) ? json_decode($config->options) : DefaultSettings::onlineMsiOptions();
        $paymentSelection = $request->get('paymentSelection'); // either "TOTAL" or "DEPOSIT"
        $paymentPlanCard = $request->get('paymentPlanCard'); // either "amex" or "visa-master"
        $selectedPaymentPlan = $request->get($paymentPlanCard);

        // ie [{payments: 1, extraFee: 0.10}... etc]
        $msiOptions = $this->getMSIOptions($paymentPlanCard, $configOptions);

        $people = $booking->customers->count();
        $has_ref = $booking->getParentBooking();

        $totalArray = $this->calculateTotalAmount(
            $jump->type,
            $booking->getDepositExistingWithoutExtraFee(),
            $booking->getReservationDiffExistingWithoutExtraFee(),
            $paymentSelection,
            $msiOptions,
            $selectedPaymentPlan
        );

        /*
         * OpenPay process
         */

        // Creates Customer for the Transaction
        $customer = $this->createOpenpayCustomer(
            $booking->getLeader()->first_name,
            $booking->getLeader()->first_name,
            $booking->org_phone,
            $booking->org_email
        );

        // Process the payment with openpay API
        $payment = $this->openPayProcess(
            $request,
            $customer,
            $people . " x " . $jump->description . " (Reserva #" . $booking->code . ")",
            $totalArray->total,
            $selectedPaymentPlan
        );

        // Check Payment Status
        $payment_is_valid = $this->openPayValidation($payment);
        if (!$payment_is_valid) {
            return redirect()->route('my.booking.payment', [$booking->code]);
        }

        $this->saveBookingPayment($payment, $booking, $totalArray, $paymentSelection);
        $this->checkParentBookingReferral($booking, $has_ref);
        $this->openPaySendMails($booking);

        $request->session()->flush();
        return redirect()->route('my.booking.code', [$booking->code]);
    }

    /**
     * NEW BOOKING FREQUENT CLIENT
     */
    public function newBookingFrequentClient()
    {
        return view('pages/admin/associate/form');
    }
    public function newBookingFrequentClientDo(Request $request)
    {
        if (Sentinel::inRole('moderator')) {
            return redirect()->route('home');
        }

        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'dropzone' => 'required',
            'phone' => 'required',
            'budget' => 'required',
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

        $jump_date = Carbon::parse('2030-05-07');
        $jump_time = '10:00:00';

        // INICIO New Booking
        $booking = new Booking();
        $booking->code = str_random(5);
        $booking->jump_date = $jump_date;
        $booking->jump_time = $jump_time;
        $booking->budget = $request->get('budget');
        $booking->follow_date = $jump_date->addWeek();
        $booking->comments = 'N/A';
        $booking->is_confirmed = 3; // Crear usuario onlinebooking
        $booking->is_pending = false;
        $booking->seller_id = Sentinel::getUser()->id;
        $booking->promo_id = ($dz->getPromoActive() != null) ? $dz->getPromoActive()->id : null;

        $booking->org_name = $request->get('first_name') . ' ' . $request->get('last_name');
        $booking->org_email = $request->get('email');
        $booking->org_phone = $request->get('phone');

        $dz->bookings()->save($booking);

        $customer = new Customer();
        $customer->first_name = $request->get('first_name');
        $customer->last_name = $request->get('last_name');
        $customer->email = $request->get('email');
        $customer->phone = $request->get('phone');
        $customer->phone_work = '123' . str_random(4);
        $customer->phone_mobile = '123' . str_random(4);
        $booking->customers()->save(
            $customer,
            [
                'jump_id' => $jump->id,
                'multimedia_id' => null,
                'is_leader' => true,
                'has_jumped' => false,
                'has_price' => 50000,
                'clave_budget' => 'ASSOCIATE BOOKING',
            ]
        );

        $payment = new Payment();
        $payment->booking_id = $booking->id;
        $payment->created_at = Carbon::now('America/Mexico_City');
        $payment->type = 'Ingreso de Asociado';
        $payment->transaction_string = 'Asociado';
        $payment->concept = 'Suscripcion de Asociado';
        $payment->amount = 1000;
        $payment->currency = 'MXN';
        $payment->is_verified = true;
        $payment->save();

        $subject = 'Registro de Asociado de ' . $booking->org_name . ' en ' . $booking->dropzone->name;

        Mail::send(
            'mail/associate_notification',
            array('b' => $booking),
            function ($m) use ($booking, $subject) {
                $m->to($booking->org_email, $booking->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject($subject);
            }
        );

        Session::flash('alert-success', 'Associate #' . $booking->code . ' ' . $booking->org_name . 'Successfully Created');
        return redirect()->route('dz', [$dz->id]);
    }
    public function createOnlineBooking(Request $request, $dz, $code, $jump_date, $jump_time)
    {
        $booking = new Booking();
        $booking->dropzone_id = $dz->id;
        $booking->code = $code;
        $booking->jump_date = $jump_date;
        $booking->jump_time = $jump_time;
        $booking->budget = ($request->session()->get('paymentType') == 'MSI') ? $request->session()->get('budget') . ' MSI' : $request->session()->get('budget');
        $booking->follow_date = $request->session()->get('follow_date');
        $booking->comments = $request->session()->get('comments');
        $booking->is_confirmed = 2;
        $booking->seller_id = 2; // hector@skydivecuautla.com
        $booking->is_pending = false;
        $booking->promo_id = ($dz->getPromoActive() != null) ? $dz->getPromoActive()->id : null;

        $booking->save();
        return $booking;
    }

    /**
     * Utility Methods
     */
    public function createOrganizer(Request $request, $booking, $jump, $has_price)
    {
        $customer = new Customer();
        $customer->first_name = $request->session()->get('org_firstname');
        $customer->last_name = $request->session()->get('org_lastname');
        $customer->email = $request->session()->get('org_email');
        $customer->phone = $request->session()->get('org_phone');
        $customer->phone_work = '123' . str_random(4);
        $customer->phone_mobile = '123' . str_random(4);
        $booking->customers()->save(
            $customer,
            [
                'jump_id' => $jump->id,
                'multimedia_id' => null,
                'is_leader' => true,
                'has_jumped' => false,
                'has_price' => $has_price,
                'clave_budget' => 'ONLINE BOOKING',
            ]
        );

        $booking->org_name = $customer->first_name . ' ' . $customer->last_name;
        $booking->org_email = $customer->email;
        $booking->org_phone = $customer->phone;
        $booking->update();
    }

    public function createGroupCustomers(Request $request, $booking, $jump, $max, $has_price)
    {
        if ($max > 1) {
            for ($i = 2; $i <= $max; $i++) {
                $customer = new Customer();
                $customer->first_name = $request->session()->get('name_pax' . $i);
                $customer->last_name =  $request->session()->get('last_pax' . $i);
                $customer->email = ' ';
                $customer->phone = ' ';
                $customer->phone_work = ' ';
                $customer->phone_mobile = ' ';
                $booking->customers()->save(
                    $customer,
                    [
                        'jump_id' => $jump->id,
                        'multimedia_id' => null,
                        'is_leader' => false,
                        'has_jumped' => false,
                        'has_price' => $has_price,
                        'clave_budget' => 'ONLINE BOOKING',
                    ]
                );
            }
        }
    }

    public function setPrice($jump, $paymentType)
    {
        switch ($paymentType) {
            case 'D':
            case 'F':
                return $jump->desired_price;
                break;
            case 'MSI':
                return $jump->msi_price;
                break;
            default:
                return $jump->desired_price;
        }
    }

    public function checkInBoriginalJumpPriceookingReferrals(Request $request, $booking, $max)
    {
        if ($booking->promo_id != null and  $booking->getReservationDiff() != 0) {
            if ($booking->customers()->count() > 1) {
                for ($i = 2; $i <= $max; $i++) {
                    $cpay = new Payment();
                    $cpay->booking_id = $booking->id;
                    $cpay->created_at = Carbon::now();
                    $cpay->transaction_string = $request->session()->get('name_pax' . $i) . ' ' . $request->session()->get('last_pax' . $i);
                    $cpay->concept = 'Promo INVITA AMIGOS';
                    $cpay->type = 'INVITACION';
                    $cpay->amount = $booking->promotion->promo_amount;
                    $cpay->currency = 'MXN';
                    $cpay->is_verified = true;
                    $cpay->save();
                }
            }
        }
    }
    public function createReferral($booking, $referral)
    {
        $newRef = new Referral();
        $newRef->code = $referral->code . '_' . $booking->code;
        $newRef->referredBy_code = $referral->code;
        $newRef->referredBy_id = $referral->id;
        $newRef->taken_flag = true;
        $newRef->taken_booking_code = $booking->code;
        $newRef->taken_booking_id = $booking->id;
        $newRef->date = Carbon::now('America/Mexico_City');
        $newRef->is_confirmed = true;
        $newRef->amount = $referral->promotion->promo_amount;
        $newRef->save();
    }
    public function giveParentReferralBenefit($booking, $referral)
    {
        foreach ($booking->customers as $cus) {
            $cpay = new Payment();
            $cpay->booking_id = $referral->id;
            $cpay->created_at = Carbon::now();
            $cpay->transaction_string = $cus->last_name . ' ' . $cus->first_name;
            $cpay->concept = 'Promo INVITA AMIGOS';
            $cpay->type = 'INVITACION';
            $cpay->amount = $booking->promotion->promo_amount;
            $cpay->currency = 'MXN';
            $cpay->is_verified = true;
            $cpay->save();
        }
    }
    public function checkParentBookingReferral($booking, $ref)
    {
        if ($ref != null) {
            $referral = Booking::where('code', $ref)->first();
            if ($referral != null) {
                $this->createReferral($booking, $referral);
                // Referral Benefit
                $this->giveParentReferralBenefit($booking, $referral);

                Mail::send(
                    'mail/referral_addition',
                    array('b' => $booking, 'ref' => $referral),
                    function ($m) use ($booking, $referral) {
                        $m->to($referral->org_email, $referral->org_name)
                            ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                            ->subject('' . $booking->org_name . ' ha aceptado tu Invitación en ' . $booking->dropzone->name);
                    }
                );
            } else {
                Log::error('No Referral Code Found!');
            }
        }
    }
    public function openPaySendMails($booking)
    {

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
            array('b' => $booking, 'ps' => $booking->getPayments()),
            function ($m) use ($booking, $files) {
                $m->to($booking->org_email, $booking->org_name)
                    ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                    ->subject('Confirmación de Reservación de ' . $booking->org_name . ' en ' . $booking->dropzone->name);

                switch ($booking->dropzone_id) {
                    case 2:
                        $m->attach($files[1][0], ['as' => $files[1][1], 'mime' => $files[1][2]]);
                        $m->attach($files[2][0], ['as' => $files[2][1], 'mime' => $files[2][2]]);
                        break;
                    case 1:
                    default:
                        $m->attach($files[0][0], ['as' => $files[0][1], 'mime' => $files[0][2]]);
                }
            }
        );
    }
    public function codeAlreadyUsed($code)
    {
        return (Booking::where('code', $code)->first() != null) ? true : false;
    }

    /**
     * SMS Messaging
     */
    public function sendOnlineBookingSMS($org_phone, $dz, $booking, $jump_date, $jump_time)
    {
        //$smsMessage = "Tu reserva online en {$dz->name} para el {$jump_date->format('d-m-Y')} a las {$jump_time} ha sido completada. Ve los detalles en: https://skydivecuautla.com/mi-reserva/IMWZPC";
        //$mobile_phone = SmsService::formatMobilePhone($org_phone);
        //SmsService::sendSms($smsMessage, $mobile_phone);
    }

    /**
     * Open Pay Receipts
     */

    public function generateOpenPayReceiptsByDate($dropzone, $date)
    {
        $openPayPayments = [];

        $queryDate = Carbon::parse($date)->format('Y-m-d');

        $bookings = Booking::where('dropzone_id', $dropzone)
            ->where('jump_date', $queryDate)
            ->where('is_pending', false)
            ->orderBy('jump_time')->get();

        if ($bookings->count() == 0) {
            return [];
        }

        // OBTAIN PAYMENTS FROM BOOKINGS
        foreach ($bookings as $b) {
            $p = $b->payments()->where('type', 'LIKE', 'OPENPAY%')->get();

            if (count($p) > 0) {
                foreach ($p as $pay) {
                    $cardData = json_decode($pay->additional_data, true);
                    $pay->cardData = $cardData;
                    $pay->bdesc = $b->customers()->count() . " x " . $b->getJump()->description . " (Reserva #" . $b->code . ")";
                    array_push($openPayPayments, $pay);
                }
            }
        }

        return (count($openPayPayments) > 0) ? $openPayPayments : [];
    }

    public function generatePdfReceipts($dropzone, $date)
    {
        return view('pdf/openPayReceipt')->with('date', Carbon::parse($date)->format('Y-m-d'))->with('dz', $dropzone);
    }

    /*
     * Verify OpenPay  Amounts
     */
    public function verifyAmountsWithOpenPay($from = null, $to = null)
    {

        $from = (isset($from)) ? Carbon::parse($from) : Carbon::now()->subMonth();
        $to = (isset($to)) ? Carbon::parse($to) : Carbon::now();
        $results = [];
        $payments = Payment::where('type', 'LIKE', 'OPENPAY%')
            ->whereNotNull('openpay_trans_id')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        foreach ($payments as $pay) {
            $remoteCharge = null;
            try {
                $remoteCharge = $this->_openpay->charges->get($pay->openpay_trans_id);
            } catch (\OpenpayApiTransactionError $e) {
                Log::error($e->getdescription());
            } catch (\OpenpayApiRequestError $e) {
                Log::error($e->getdescription());
            } catch (\OpenpayApiConnectionError $e) {
                Log::error($e->getdescription());
            } catch (\OpenpayApiAuthError $e) {
                Log::error($e->getdescription());
            } catch (\OpenpayApiError $e) {
                Log::error($e->getdescription());
            } catch (Exception $e) {
                Log::error($e->getdescription());
            }

            if ($remoteCharge != null) {
                array_push(
                    $results,
                    'DATE ' . $pay->created_at->format('Y-m-d')
                        . ' | BOOKING (' . $pay->booking->code
                        . ') | CUSTOMER (' . $pay->booking->org_name
                        . ') | ' .
                        'TRANSACTION ID (' . $pay->openpay_trans_id . ' / ' . $remoteCharge->id . ')'
                        . ' | LOCAL DB AMOUNT: ' . $pay->amount
                        . ' | OPENPAY AMOUNT: ' . $remoteCharge->amount
                        . ' -----> ' . (($pay->amount === $remoteCharge->amount) ? 'MATCH' : 'NO MATCH')
                );
            }
        }
        return $results;
    }
} // END CLASS
