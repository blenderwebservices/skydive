<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Customer;
use App\Dropzone;
use App\Jump;
use App\Schedule;
use Carbon\Carbon;
use function Couchbase\defaultDecoder;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
/*
 * Paypal Rest API Library
 */
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Mcamara\LaravelLocalization\LaravelLocalization;
use PayPal\Api\Address;
use PayPal\Api\Amount;
use PayPal\Api\CreditCard;
use PayPal\Api\Details;
use PayPal\Api\FundingInstrument;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Exception\PayPalConnectionException;
use Paypal\Rest;
use Paypal\Api;
use PayPal\Rest\ApiContext;
use phpDocumentor\Reflection\DocBlock\Tags\Return_;
use ReCaptcha\ReCaptcha;
use App\Http\Controllers\DefaultSettings;

define('CAPTCHA_SECRET', '6Le-miQTAAAAAJU4uA2IDxNICB7-a_z_t6bQKL2K');

class PaypalController extends Controller
{

    /**
     * Paypal Api Context Constructor
     */
    private $_api_context;
    public function __construct()
    {
        // Setup Paypal api context
        $paypal_conf = Config::get('paypal');
        $this->_api_context = new ApiContext(
            new OAuthTokenCredential(
                'ART-Xhhb1AP8ip9at84udvq-45ZYGrT5V1d0JhC6XzWWkyaE7WBWKYb_Ptuk6IlQPadh0IuOwYxRuTWH',
                'EJU37_piPLseU3NJmzmNUpDwdIknNUjEunPuAT9vmnGcJ-Fr-9deTD22REOq2f9TyNxFgfsQrCkBxKRD'
            )
        );
        $this->_api_context->setConfig(array(
            'mode' => 'live',
            'http.ConnectionTimeOut' => 30,
            'log.LogEnabled' => true,
            'log.FileName' => storage_path() . '/logs/paypal.log',
            'log.LogLevel' => 'FINE'
        ));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function select()
    {
        return view('pages/booking/selection');
    }
    public function index()
    {
        return view('pages/booking/calendar');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $dz, $date, $hour)
    {
        $week = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
        $cdate = Carbon::parse($date);

        $d = Dropzone::find($dz);

        $ex = $d->exceptions()->where('date', $cdate)->where('hour', $hour)->first();
        if ($ex != null) {
            $sc = $ex;
        } else {
            $sc = $d->schedules->where('day_week', $week[$cdate->dayOfWeek])->where('hour', $hour)->first();
        }

        if ($d == null) {
            redirect()->back(302);
        }
        if ($sc == null) {
            redirect()->back(302);
        }
        if ($request->session()->get('ref') != null) {
            $ref = Booking::where('code', $request->session()->get('ref'))->first();
            return view('pages/booking/booking_form')
                ->with('ref', $ref)
                ->with('dz', $d)
                ->with('sc', $sc)
                ->with('date', $cdate);
        }
        return view('pages/booking/booking_form')
            ->with('dz', $d)
            ->with('sc', $sc)
            ->with('date', $cdate);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postPaymentProcess(Request $request)
    {
        $dz = Dropzone::find($request->get('InputDz'));
        if ($dz == null) {
            Session::flash('alert-danger', 'Error. Zona de Salto no Encontrada');
            return redirect()->back();
        }
        $this->validate($request, [
            'InputDz' => 'required',
            'InputName' => 'required',
            'InputLastname' => 'required',
            'InputEmail' => 'required|confirmed',
            'InputEmail_confirmation' => 'required',
            'InputPhone' => 'required|confirmed',
            'InputPhone_confirmation' => 'required',
            'InputDate' => 'required',
            'InputHour' => 'required',
            'InputPeople' => 'required',
            'InputPaymentOrg' => 'required',
            //'g-recaptcha-response' => 'required',
        ]);

        /*
        $recaptcha = new ReCaptcha(CAPTCHA_SECRET);
        $resp = $recaptcha->verify($request->get('g-recaptcha-response'),$request->getClientIp());

        if(!$resp->isSuccess()){
            Session::flash('alert-danger', $resp->getErrorCodes());
            return redirect()->back();
        }
        */
        $dz = Dropzone::find($request->get('InputDz'));
        if ($dz == null) {
            Session::flash('alert-danger', 'Error. Dropzone not Found');
            return redirect()->back()->with($request);
        }
        $j = Jump::find($request->get('InputJump'));
        if ($j == null) {
            Session::flash('alert-danger', 'Error. Jump Type not Found');
            return redirect()->back();
        }

        $days = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];
        $h = $request->get('InputHour');
        $myDate = Carbon::parse($request->get('InputDate'));

        $ref = $request->session()->get('ref');
        /*
        $sc = Schedule::find($request->get('InputHour'));
        if($sc==null){
            Session::flash('alert-danger','Error. Schedule not Found');
            return redirect()->back();
        }*/

        $sc = $dz->exceptions()->where('hour', $h)->where('date', $myDate)->first();
        if ($sc == null) {
            $sc = $dz->schedules()->where('hour', $h)->where('day_week', $days[$myDate->dayOfWeek])->first();
            if ($sc == null) {
                Session::flash('alert-danger', 'Error. Schedule not Found');
                return redirect()->back();
            }
        }

        $date = Carbon::parse($request->get('InputDate'));
        $max = $request->get('InputPeople');

        $request->session()->put('code', str_random(6));
        $request->session()->put('dropzone', $dz->id);
        $request->session()->put('jump_date', $date->format('d-m-Y'));
        $request->session()->put('jump_time', $sc->hour);
        $request->session()->put('budget', 'ONLINE BOOKING');
        $request->session()->put('follow_date', $date->addDays(3));
        $request->session()->put('comments', ($request->get('InputComments') == null) ? 'No Comments' : $request->get('InputComments'));
        $request->session()->put('org_firstname', $request->get('InputName'));
        $request->session()->put('org_lastname', $request->get('InputLastname'));
        $request->session()->put('org_email', $request->get('InputEmail'));
        $request->session()->put('org_phone', $request->get('InputPhone'));
        $request->session()->put('org_payment', $request->get('InputPaymentOrg'));
        $request->session()->put('people', $max);
        $request->session()->put('jump_id', $j->id);
        $request->session()->put('jump_price', ($j->msi == true) ? $j->msi_price : $j->desired_price);
        $request->session()->put('jump_deposit', $j->desired_deposit);
        $request->session()->put('jump_total', $j->desired_deposit * $max);

        $total_pay = 0;
        if ($request->get('InputPaymentOrg') == 'D') {
            $total_pay += $j->online_deposit;
        } else {
            if ($j->msi) {
                $total_pay += $j->msi_price;
            } else {
                if (isset($ref)) {
                    $total_pay += $j->referral_price;
                } else {
                    $total_pay += $j->regular_price;
                }
            }
        }

        if ($max > 1) {
            for ($i = 2; $i <= $max; $i++) {
                $request->session()->put('name_pax' . $i, $request->get('InputNamePax' . $i));
                $request->session()->put('last_pax' . $i, $request->get('InputLastPax' . $i));
                $request->session()->put('paym_pax' . $i, $request->get('InputPayment' . $i));
                if ($request->get('InputPayment' . $i) == 'D') {
                    $total_pay += $j->online_deposit;
                } else {
                    if ($j->msi) {
                        $total_pay += $j->msi_price;
                    } else {
                        if (isset($ref)) {
                            $total_pay += $j->referral_price;
                        } else {
                            $total_pay += $j->regular_price;
                        }
                    }
                }
            }
        }
        $request->session()->put('total_payment', $total_pay);

        return redirect()->route('paypal.confirm.placeholder', [$request->session()->get('code')]);
    }

    public function edit($bid)
    {
        $b = Booking::where('code', $bid)->first();
        if ($b == null) {
            return redirect()->back();
        }

        return view('pages/booking/booking_edit')->with('b', $b);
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
        $b = Booking::where('code', $id)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Reservación no encontrada');
            return redirect()->back();
        }

        $leader = $b->getLeader();
        if ($request->get('InputName') != null) {
            $leader->first_name = $request->get('InputName');
        }
        if ($request->get('InputLastname') != null) {
            $leader->last_name = $request->get('InputLastname');
        }
        if ($request->get('InputEmail') != null) {
            $leader->email = $request->get('InputEmail');
        }
        if ($request->get('InputPhone') != null) {
            $leader->phone = $request->get('InputPhone');
        }
        $leader->update();

        $recaptcha = new ReCaptcha(CAPTCHA_SECRET);
        /*$resp = $recaptcha->verify($request->get('g-recaptcha-response'),$request->getClientIp());
        if(!$resp->isSuccess()){
            Session::flash('alert-danger', $resp->getErrorCodes());
            return redirect()->back();
        }*/
        Session::flash('alert-success', 'Datos actualizados correctamente');
        return redirect()->route('paypal.confirm', ['bookings' => $b->id]);
    }

    public function confirm(Request $request, $id)
    {
        return "CONFIRM";
        $b = Booking::where('code', $id)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Reservación no encontrada');
            return redirect()->back();
        }
        if ($request->session()->get('ref') != null) {
            $ref = Booking::where('code', $request->session()->get('ref'))->first();
            return view('pages/booking/booking_confirmation')
                ->with('ref', $ref)
                ->with('b', $b);
        }
        return view('pages/booking/booking_confirmation')->with('b', $b);
    }


    public function confirmPlaceholder(Request $request, $id = 0)
    {
        if ($request->session()->get('code') != null and $id == $request->session()->get('code')) {
            if ($request->session()->get('ref') != null) {
                $ref = Booking::where('code', $request->session()->get('ref'))->first();
                return view('pages/booking/booking_confirmation')
                    ->with('ref', $ref)
                    ->with('sb', $request->session()->all());
            }
            return view('pages/booking/booking_confirmation')
                ->with('sb', $request->session()->all());
        } else {
            $b = Booking::where('code', $id)->first();
            if ($b == null) {
                Session::flash('alert-danger', 'Error. Reservación no encontrada');
                return redirect()->back();
            }

            if ($request->session()->get('ref') != null) {
                $ref = Booking::where('code', $request->session()->get('ref'))->first();
                return view('pages/booking/booking_confirmation')
                    ->with('ref', $ref)
                    ->with('b', $b);
            }
            return view('pages/booking/booking_confirmation')
                ->with('b', $b);
        }
    }

    public function confirmPayment($id = 0)
    {
        $b = Booking::where('code', $id)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Reservación no encontrada');
            return redirect()->back();
        }

        return view('pages/booking/booking_payment_selection')->with('b', $b)->with('jump', $b->getJump());
    }

    public function confirmExistingBookingPayment($id = 0)
    {
        $b = Booking::where('code', $id)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Reservación no encontrada');
            return redirect()->back();
        }

        return view('pages/booking/booking_payment_selection')->with('b', $b)->with('jump', $b->getJump());
    }

    public function confirmPaymentPlaceholder(Request $request, $id = 0)
    {
        $people = $request->session()->get('people');
        $jump = Jump::find($request->session()->get('jump_id'));
        $dropzone = Dropzone::find($request->session()->get('dropzone'));
        $config = $dropzone->getConfigByName('CustomMSIPrices');
        $paymentLimit = $dropzone->getConfigByName('OpenPayAmountLimit');
        $budgetPriceConfig = $dropzone->getConfigByName('CustomBudgetPrices');
        $budgetPriceOptions = ($budgetPriceConfig != null) ? json_decode($budgetPriceConfig->options) : DefaultSettings::budgetPriceOptions();

        $viewToReturn = view('pages/booking/booking_payment_selection');
        $viewToReturn->with('options', ($config != null) ? json_decode($config->options) : DefaultSettings::onlineMsiOptions());
        $viewToReturn->with('maxPaymentLimit', ($paymentLimit != null) ? json_decode($paymentLimit->options)->maxAmount : DefaultSettings::ONLINE_PAYMENT_MAX_AMOUNT);
        $viewToReturn->with('minPaymentLimit', ($paymentLimit != null) ? json_decode($paymentLimit->options)->minAmount : DefaultSettings::ONLINE_PAYMENT_MIN_AMOUNT);

        $viewToReturn->with('budgetCustomPrice', null);

        $viewToReturn->with('jump', $jump);

        if ($request->session()->get('code') != null and $id == $request->session()->get('code')) {
            $viewToReturn->with('sb', $request->session()->all());

            if ($request->session()->get('ref') != null) {
                $ref = Booking::where('code', $request->session()->get('ref'))->first();
                $viewToReturn->with('ref', $ref);

                foreach ($budgetPriceOptions as $bpOption) {
                    if ($bpOption->budgetType == $ref->budget) {
                        $viewToReturn->with('budgetCustomPrice', $bpOption->customPrice);
                    }
                }
            }
        } else {
            $booking = Booking::where('code', $id)->first();
            if ($booking == null) {
                Session::flash('alert-danger', 'Error. Reservación no encontrada');
                return redirect()->back();
            }
            $viewToReturn->with('b', $booking);

            if ($request->session()->get('ref') != null) {
                $ref = Booking::where('code', $request->session()->get('ref'))->first();
                $viewToReturn->with('ref', $ref);
            }
        }

        return $viewToReturn;
    }

    public function printDepositData($id)
    {
        $b = Booking::where('code', $id)->first();
        if ($b == null) {
            Session::flash('alert-danger', 'Error. Reservación no encontrada');
            return redirect()->back();
        }
        return view('pages/booking/booking_deposit_info')
            ->with('b', $b);
    }

    /**
     * PAYPAL ACCOUNT PAYMENTS
     */

    public function getPaymentProcess(Request $request, $id)
    {
        /*
         * Get Booking
         */
        $this->validate($request, [
            'opt' => 'required',
            'paymentTotal' => 'required',
        ]);

        if ($request->session()->get('code') != null and $id == $request->session()->get('code')) {
            $jump = Jump::find($request->session()->get('jump_id'));
            $qty = $request->session()->get('people');
            $opt = $request->get('opt');
            $code = $request->session()->get('code');
        } else {
            $book = Booking::where('code', $id)->first();
            if ($book == null) {
                Session::flash('alert-danger', 'Error. Reservación no encontrada');
                redirect()->back();
            }

            $jump = $book->getJump();
            $qty = $book->customers->count();
            $opt = $request->get('opt');
            $code = $book->code;
        }

        $finalprice = 0;

        switch ($opt) {
            case 'paypal_deposit':
                $finalprice = $jump->desired_deposit;
                break;
            case 'paypal_total':
                $finalprice = $jump->desired_price;
                break;
            case 'mercadopago_deposit':
                return redirect()->route('mercadopago.payment.do', [$request->session()->get('code'), $jump->description, $qty, $jump->desired_deposit]);
            case 'mercadopago_total':
                return redirect()->route('mercadopago.payment.do', [$request->session()->get('code'), $jump->description, $qty, $jump->desired_price]);
            default:
                $dz = Dropzone::find($request->session()->get('dropzone'));

                $b = new Booking();
                $b->code = $request->session()->get('code');
                $b->jump_date = $request->session()->get('jump_date');
                $b->jump_time = $request->session()->get('jump_time');
                $b->budget = $request->session()->get('budget');
                $b->follow_date = $request->session()->get('follow_date');
                $b->comments = $request->session()->get('comments');
                $b->is_confirmed = true;

                $dz->bookings()->save($b);

                Session::put('current_booking_id', $b->id);

                $b->code = $b->id . $b->code;
                $b->update();

                $c = new Customer();

                $c->first_name = $request->session()->get('org_firstname');
                $c->last_name = $request->session()->get('org_lastname');
                $c->email = $request->session()->get('org_email');
                $c->phone = $request->session()->get('org_phone');
                $c->phone_work = '123' . str_random(4);
                $c->phone_mobile = '123' . str_random(4);
                $b->customers()->save($c, ['jump_id' => $request->session()->get('jump_id'), 'multimedia_id' => null, 'is_leader' => true, 'has_jumped' => false]);

                $b->org_name = $c->first_name . ' ' . $c->last_name;
                $b->org_email = $c->email;
                $b->org_phone = $c->phone;
                $b->update();

                $max = $request->session()->get('people');
                if ($max > 1) {
                    for ($i = 2; $i <= $max; $i++) {
                        $c = new Customer();

                        $c->first_name = 'Jumper #' . $i;
                        $c->last_name = 'Jumper #' . $i;
                        $c->email = 'Jumper#' . $i . '@mail.com';
                        $c->phone = '123' . str_random(4);
                        $c->phone_work = '123' . str_random(4);
                        $c->phone_mobile = '123' . str_random(4);
                        $b->customers()->save($c, ['jump_id' => $request->session()->get('jump_id'), 'multimedia_id' => null, 'is_leader' => false, 'has_jumped' => false]);
                    }
                }

                $locale = 'es';

                Mail::send(
                    'mail.' . $locale . '.online_booking',
                    array('booking' => $b),
                    function ($m) use ($b) {
                        $m->to($b->getLeader()->email, $b->getLeader()->email)
                            ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                            ->subject($b->dropzone->description . ' ' . $b->getLeader()->first_name . ' ' . $b->getLeader()->last_name);
                    }
                );
                return view('pages/booking/booking_deposit_info')->with('b', $request->session()->get('code'));
        }

        /*
         * Configure Paypal SDK Api
         */
        $sdkConfig = array(
            'mode' => 'live',
            'http.ConnectionTimeOut' => 30,
            'log.LogEnabled' => true,
            'log.FileName' => storage_path() . '/logs/paypal.log',
            'log.LogLevel' => 'FINE'
        );

        // HECTOR LIVE
        /*
        $cred = new OAuthTokenCredential(
            'ART-Xhhb1AP8ip9at84udvq-45ZYGrT5V1d0JhC6XzWWkyaE7WBWKYb_Ptuk6IlQPadh0IuOwYxRuTWH',
            'EJU37_piPLseU3NJmzmNUpDwdIknNUjEunPuAT9vmnGcJ-Fr-9deTD22REOq2f9TyNxFgfsQrCkBxKRD',
            $sdkConfig);
        */
        // JOSE LIVE
        $cred = new OAuthTokenCredential(
            'AcMeo6_Js3zLpehwdrz8Sf7RFjvQVsguQe-reIcb75FdZyB-I5hIjWMTLEhvZmtSLHo8mZWBkOheCjmt',
            'EHMzV3ftQgx15oQ1PxrWMXHRq9ABpkwngDrUfQfKed2W6YxQxvkE13B6kq7EOBJl2UbJawJlhCnjE5a3',
            $sdkConfig
        );

        $apiContext = new ApiContext($cred, 'Request' . time());
        $apiContext->setConfig($sdkConfig);

        $payer = new Payer();
        $payer->setPaymentMethod("paypal");

        /*
         * ADDING ITEMS
         */
        $itemList = new ItemList();

        $item1 = new Item();
        $item1->setName($jump->name)
            ->setDescription($jump->description)
            ->setCurrency("MXN")
            ->setQuantity($qty)
            ->setPrice($finalprice);

        $itemList->addItem($item1);


        $details = new Details();
        $details->setShipping(1)
            ->setTax(0.0)
            ->setSubTotal($item1->getQuantity() * $item1->getPrice());
        /*
         *
         */

        $amount = new Amount();
        $amount->setCurrency('MXN')
            ->setTotal($item1->getQuantity() * $item1->getPrice())
            ;

        $text = "";
        if ($opt == "opt1") {
            $text .= "(" . $finalprice . ") Deposito Salto Tandem 500MXN x " . $qty . " Pasajeros";
        } else {
            $text .= "(" . $finalprice . "MXN) Pago Total Salto Tandem " . $jump->desired_price . "MXN x " . $qty . " Pasajeros";
        }

        $transaction = new Transaction();
        $transaction->setDescription($text)
            ->setAmount($amount)
            ->setItemList($itemList);

        //$baseUrl = getBaseUrl();
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(URL::route('paypal.status', ['dropzones' => $code]));
        $redirectUrls->setCancelUrl(URL::route('paypal.confirm', ['dropzones' => $code]));

        $payment = new Payment();
        $payment->setIntent("sale");
        $payment->setPayer($payer);
        $payment->setRedirectUrls($redirectUrls);
        $payment->setTransactions(array($transaction));

        try {
            $payment->create($apiContext);
        } catch (\PayPal\Exception\PPConnectionException $ex) {
            if (\Config::get('app.debug')) {
                echo "Exception: " . $ex->getMessage() . PHP_EOL;
                $err_data = json_decode($ex->getData(), true);
                exit;
            } else {
                die('Some error occur, sorry for inconvenient');
            }
        }

        foreach ($payment->getLinks() as $link) {
            if ($link->getRel() == 'approval_url') {
                $redirect_url = $link->getHref();
                break;
            }
        }

        // add payment ID to session
        Session::put('paypal_payment_id', $payment->getId());

        if (isset($redirect_url)) {
            // redirect to paypal
            return Redirect::away($redirect_url);
        }
    }

    public function getPaymentCardProcess(Request $request)
    {
        /*
         * Get Booking
         */
        $this->validate($request, [
            'opt' => 'required',
        ]);

        $book = Booking::find(Session::get('current_booking_id'));
        if ($book == null) {
            redirect()->back();
        }
        $jump = $book->getJump();
        $leader = $book->getLeader();
        $qty = $book->customers->count();
        $finalprice = $request->get('opt');

        /*
         * Configure Paypal SDK Api
         */
        $sdkConfig = array(
            'mode' => 'sandbox',
            'http.ConnectionTimeOut' => 30,
            'log.LogEnabled' => true,
            'log.FileName' => storage_path() . '/logs/paypal.log',
            'log.LogLevel' => 'FINE'
        );

        $cred = new OAuthTokenCredential(
            'AekPr80Q8BvFBvbCap5Gwa7u9DNy-ob0-epk2SUt9DRLSj3inAazj09l0Jamt_qvX8WFdghDVlWgQ1WY',
            'EIZpvQ83uzUE28PY2kp6l_VIQtXdaRdkcd3Ugekllhp_EZhdLM2Ld7KJMNRhsrtKOt86ZAMJd81HpRcg',
            $sdkConfig
        );


        $apiContext = new ApiContext($cred, 'Request' . time());
        $apiContext->setConfig($sdkConfig);

        /*
         * ADDING CREDIT CARDS
         */
        $addr = new Address();
        $addr->setLine1('52 N Main ST');
        $addr->setCity('Johnstown');
        $addr->setCountryCode('US');
        $addr->setPostalCode('43210');
        $addr->setState('OH');

        $card = new CreditCard();
        $card->setNumber('4037076651110107');
        $card->setType('visa');
        $card->setExpireMonth('04');
        $card->setExpireYear('2021');
        $card->setCvv2('123');
        $card->setFirstName('Test');
        $card->setLastName('Shopper');
        $card->setBillingAddress($addr);

        $fi = new FundingInstrument();
        $fi->setCreditCard($card);

        /*
         * ADDING PAYER
         */

        $payer = new Payer();
        $payer->setPaymentMethod('credit_card')
            ->setFundingInstruments(array($fi));

        /*
         * ADDING ITEMS
         */
        $item1 = new Item();
        $item1->setName($jump->description)
            ->setDescription($jump->description)
            ->setCurrency("MXN")
            ->setQuantity($qty)
            ->setPrice($jump->desired_price);

        $itemList = new ItemList();
        $itemList->addItem($item1);

        $details = new Details();
        $details->setShipping(1)
            ->setTax(0.0)
            ->setSubTotal($qty * $item1->getPrice());
        /*
         *
         */

        $amount = new Amount();
        $amount->setCurrency("MXN")
            ->setTotal($qty * $item1->getPrice())
            ;

        $text = "";
        if ($finalprice / $qty == 500) {
            $text .= "(" . $finalprice . ") Deposito Salto Tandem 500MXN x " . $qty . " Pasajeros";
        } else {
            $text .= "(" . $finalprice . "MXN) Pago Total Salto Tandem " . $jump->desired_price . "MXN x " . $qty . " Pasajeros";
        }

        $transaction = new Transaction();
        $transaction->setDescription($text)
            ->setAmount($amount)
            ->setItemList($itemList);

        //$baseUrl = getBaseUrl();
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(URL::route('paypal.status'))
            ->setCancelUrl(URL::route('paypal.status'));

        $payment = new Payment();
        $payment->setIntent("sale")
            ->setPayer($payer)
            ->setRedirectUrls($redirectUrls)
            ->setTransactions(array($transaction));

        try {
            $payment->create($apiContext);
        } catch (\PayPal\Exception\PPConnectionException $ex) {
            if (\Config::get('app.debug')) {
                echo "Exception: " . $ex->getMessage() . PHP_EOL;
                $err_data = json_decode($ex->getData(), true);
                exit;
            } else {
                die('Some error occur, sorry for inconvenient');
            }
        }

        foreach ($payment->getLinks() as $link) {
            if ($link->getRel() == 'approval_url') {
                $redirect_url = $link->getHref();
                break;
            }
        }

        // add payment ID to session
        Session::put('paypal_payment_id', $payment->getId());

        if (isset($redirect_url)) {
            // redirect to paypal
            return Redirect::away($redirect_url);
        }
    }

    public function getPaymentProcessDo(Request $request, $code)
    {
        // Get the payment ID before session clear
        $payment_id = Session::get('paypal_payment_id');

        // clear the session payment ID
        Session::forget('paypal_payment_id');


        if (empty(Input::get('PayerID')) || empty(Input::get('token'))) {
            return Redirect::route('paypal.confirm', [Session::get('current_booking_id')])
                ->with('error', 'Payment failed');
        }

        $payment = Payment::get($payment_id, $this->_api_context);

        // PaymentExecution object includes information necessary
        // to execute a PayPal account payment.
        // The payer_id is added to the request query parameters
        // when the user is redirected from paypal back to your site
        $execution = new PaymentExecution();
        $execution->setPayerId(Input::get('PayerID'));

        //Execute the payment
        $result = $payment->execute($execution, $this->_api_context);

        //echo '<pre>';print_r($result);echo '</pre>';exit; // DEBUG RESULT, remove it later

        if ($result->getState() == 'approved') { // payment made
            if ($request->session()->get('code') != null and $code == $request->session()->get('code')) {
                $dz = Dropzone::find($request->session()->get('dropzone'));

                $b = new Booking();
                $b->code = $request->session()->get('code');
                $b->jump_date = $request->session()->get('jump_date');
                $b->jump_time = $request->session()->get('jump_time');
                $b->budget = $request->session()->get('budget');
                $b->follow_date = $request->session()->get('follow_date');
                $b->comments = $request->session()->get('comments');
                $b->is_confirmed = true;

                $dz->bookings()->save($b);

                Session::put('current_booking_id', $b->id);

                $b->code = $b->id . $b->code;
                $b->update();

                $c = new Customer();

                $c->first_name = $request->session()->get('org_firstname');
                $c->last_name = $request->session()->get('org_lastname');
                $c->email = $request->session()->get('org_email');
                $c->phone = $request->session()->get('phone');
                $c->phone_work = '123' . str_random(4);
                $c->phone_mobile = '123' . str_random(4);
                $b->customers()->save($c, ['jump_id' => $request->session()->get('jump_id'), 'multimedia_id' => null, 'is_leader' => true, 'has_jumped' => false]);

                $b->org_name = $c->first_name . ' ' . $c->last_name;
                $b->org_email = $c->email;
                $b->org_phone = $c->phone;
                $b->update();

                $max = $request->session()->get('people');
                if ($max > 1) {
                    for ($i = 2; $i <= $max; $i++) {
                        $c = new Customer();

                        $c->first_name = 'Jumper #' . $i;
                        $c->last_name = 'Jumper #' . $i;
                        $c->email = 'Jumper#' . $i . '@mail.com';
                        $c->phone = '123' . str_random(4);
                        $c->phone_work = '123' . str_random(4);
                        $c->phone_mobile = '123' . str_random(4);
                        $b->customers()->save($c, ['jump_id' => $request->session()->get('jump_id'), 'multimedia_id' => null, 'is_leader' => false, 'has_jumped' => false]);
                    }
                }

                $locale = 'es';

                Mail::send(
                    'mail.' . $locale . '.online_booking',
                    array('booking' => $b),
                    function ($m) use ($b) {
                        $m->to($b->getLeader()->email, $b->getLeader()->email)
                            ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                            ->subject($b->dropzone->description . ' ' . $b->getLeader()->first_name . ' ' . $b->getLeader()->last_name);
                    }
                );
            } else {
                $booking = Booking::where('code', $code)->first();
            }

            $locale = 'es';

            Mail::send(
                'mail.' . $locale . '.online_booking_confirmed',
                array('booking' => $booking, 'payment' => $payment),
                function ($m) use ($booking) {
                    $m->to($booking->getLeader()->email, $booking->getLeader()->email)
                        ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                        ->subject($booking->dropzone->description . ' ' . $booking->getLeader()->first_name . ' ' . $booking->getLeader()->last_name);
                }
            );

            $p = new \App\Payment();
            $p->id = $payment->getId();
            $p->booking_id = $booking->id;
            $p->type = $payment->getPayer()->getPaymentMethod();
            $p->concept = $payment->getTransactions()[0]->getDescription();
            $p->transaction_string = $payment->getTransactions()[0]->toJSON();
            $p->amount = $payment->getTransactions()[0]->getAmount()->total;
            $links = "";
            foreach ($payment->getLinks() as $link) {
                $links .= $link->getMethod() . '-' . $link->getHref() . '-' . $link->getRel();
            }
            $p->additional_data = $payment->getIntent() . '' . $links;
            $p->is_verified = true;

            $p->save();

            Session::forget('current_booking_id');
            return view('pages/booking/booking_success')
                ->with('payment', "Pago Satisfactorio, se ha enviado un correo con la información a " . $booking->getLeader()->email);
        }
        return view('pages/booking/booking_failed')
            ->with('error', 'Payment failed');
    }

    public function success()
    {
        return 'Success';
    }

    public function failed()
    {
        return 'Failed';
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function showBankData()
    {
        $locale = 'es';
        /*Mail::send(
            'mail.'.$locale.'.online_booking',
            array('booking'=>$booking, 'payment'=>$payment),
            function ($m) use($booking) {
                $m->to($booking->getLeader()->email,$booking->getLeader()->email)
                    ->cc('info@skydivecuautla.com','info@skydivecuautla.com')
                    ->subject($booking->dropzone->description.' '.$booking->getLeader()->first_name.' '.$booking->getLeader()->last_name);
            });*/
        return view('pages/booking/booking_deposit_info');
    }
}
