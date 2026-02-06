<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Customer;
use App\Dropzone;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class MpController extends Controller
{
    private $_api_context;

    public function __construct()
    {
        require_once base_path('vendor/mercadopago/sdk/lib/mercadopago.php');
        $this->_api_context = new \MP(
            'APP_USR-5362752873498941-101315-7cc3466f96c5c19ee1580a39efe0c944__LD_LB__-62988176' //Access Token
        );
    }

    public function test()
    {
        $preference_data = array (
            "items" => array (
                array (
                    "title" => "Salto Tandem",
                    "quantity" => 1,
                    "currency_id" => "MXN",
                    "unit_price" => 2800
                )
            )
        );
        $preference = $this->_api_context->create_preference($preference_data);
        return redirect()->to($preference['response']['sandbox_init_point']);
    }

    public function sendPaymentRequest(Request $request, $id, $desc, $qty, $price)
    {
        if ($request->session()->get('code')!=null and $id==$request->session()->get('code')) {
            $dz = Dropzone::find($request->session()->get('dropzone'));
            Log::info('DATE-SESSION - '.$request->session()->get('jump_date'));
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

            $b->code = $b->id.$b->code;
            $b->update();

            $c = new Customer();

            $c->first_name = $request->session()->get('org_firstname');
            $c->last_name = $request->session()->get('org_lastname');
            $c->email = $request->session()->get('org_email');
            $c->phone = $request->session()->get('org_phone');
            $c->phone_work = '123'.str_random(4);
            $c->phone_mobile = '123'.str_random(4);
            $b->customers()->save($c, ['jump_id'=>$request->session()->get('jump_id'),'multimedia_id'=>null,'is_leader'=>true, 'has_jumped'=>false]);

            $b->org_name = $c->first_name.' '.$c->last_name;
            $b->org_email = $c->email;
            $b->org_phone = $c->phone;
            $b->update();

            $max = $request->session()->get('people');
            if ($max>1) {
                for ($i=2; $i<=$max; $i++) {
                    $c = new Customer();

                    $c->first_name = 'Jumper #'.$i;
                    $c->last_name = 'Jumper #'.$i;
                    $c->email = 'Jumper#'.$i.'@mail.com';
                    $c->phone = '123'.str_random(4);
                    $c->phone_work = '123'.str_random(4);
                    $c->phone_mobile = '123'.str_random(4);
                    $b->customers()->save($c, ['jump_id'=>$request->session()->get('jump_id'),'multimedia_id'=>null,'is_leader'=>false, 'has_jumped'=>false]);
                }
            }

            $locale ='es';

            Mail::send(
                'mail.'.$locale.'.online_booking',
                array('booking'=>$b),
                function ($m) use ($b) {
                    $m->to($b->getLeader()->email, $b->getLeader()->email)
                        ->bcc('info@skydivecuautla.com', 'info@skydivecuautla.com')
                        ->subject($b->dropzone->description.' '.$b->getLeader()->first_name.' '.$b->getLeader()->last_name);
                }
            );
        } else {
            $b = Booking::where('code', $id)->first();
            if ($b==null) {
                Session::flash('alert-danger', 'Error. Reservación no encontrada');
                return redirect()->back();
            }
        }

        $preference_data = array (
            "items" => array (
                array (
                    "title" => $desc,
                    "quantity" => intval($qty),
                    "currency_id" => "MXN",
                    "unit_price" => intval($price)
                )
            )
        );

        $payment_data = array(
            "transaction_amount" => intval($qty)*intval($price),
            "description" => "Reservacion '. $b->code .' Déposito de ". $qty ." salto(s) - ".$desc,
            "payment_method_id" => "visa",
            "payer" => array (
                "email" => $b->org_email
            )
        );

        $payment = $this->_api_context->post("/v1/payments", $payment_data);
        //$preference = $this->_api_context->create_preference($preference_data);
        return redirect()->to($payment['response']['transaction_details']['external_resource_url']);
    }


    public function receivePayment(Request $request)
    {
        if (($request->get('id')==null and $request->get('topic')==null) or !ctype_digit($request->get('id'))) {
            return response(400);
        }

        if ($request->get('topic') == 'payment') {
            $payment_info = $this->_api_context->get("/collections/notifications/" . $request->get('id'));
            $merchant_order_info = $this->_api_context->get("/merchant_orders/" . $payment_info["response"]["collection"]["merchant_order_id"]);
        } else if ($request->get('topic') == 'merchant_order') {
            $merchant_order_info = $this->_api_context->get("/merchant_orders/" . $request->get('id'));
        }

        if ($merchant_order_info["status"] == 200) {
            // If the payment's transaction amount is equal (or bigger) than the merchant_order's amount you can release your items
            $paid_amount = 0;

            foreach ($merchant_order_info["response"]["payments"] as $payment) {
                if ($payment['status'] == 'approved') {
                    $paid_amount += $payment['transaction_amount'];
                }
            }

            if ($paid_amount >= $merchant_order_info["response"]["total_amount"]) {
                if (count($merchant_order_info["response"]["shipments"]) > 0) { // The merchant_order has shipments
                    if ($merchant_order_info["response"]["shipments"][0]["status"] == "ready_to_ship") {
                        print_r("Totally paid. Print the label and release your item.");
                    }
                } else { // The merchant_order don't has any shipments
                    print_r("Totally paid. Release your item.");
                }
            } else {
                print_r("Not paid yet. Do not release your item.");
            }
        }
    }
}
