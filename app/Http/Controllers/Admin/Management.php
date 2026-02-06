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

use ChannelLog;
use Mockery\Exception;
use Openpay;

class Management extends Controller
{
    public function index()
    {
        if (!Sentinel::inRole('admin') && !Sentinel::inRole('seller-manager')) {
            return redirect()->route('home');
        }
        return view('pages/admin/management/index');
    }

    public function myBookingIndex()
    {
        if (!Sentinel::inRole('admin') && !Sentinel::inRole('seller-manager')) {
            return redirect()->route('home');
        }

        return redirect()->route('management.portal.mybooking.filtered', ['from'=>Carbon::now()->format('Y-m-d'), 'to'=>Carbon::now()->addMonth()->format('Y-m-d'), 'seller'=>Sentinel::getUser()->id]);
    }

    public function myBookingIndexDate(Request $request, $seller = null, $from = null, $to = null)
    {
        if (!Sentinel::inRole('admin') && !Sentinel::inRole('seller-manager')) {
            return redirect()->route('home');
        }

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
                    ->where('seller_id', $seller)
                    ->get();

        return view('pages/admin/management/myIndex')
        ->with('bookings', $bookings)
        ->with('date', $actualDate)
        ->with('from', $from_date->format('Y-m-d'))
        ->with('to', $to_date->format('Y-m-d'));
    }

    public function reactJumpConsolidation()
    {
      // if (!Sentinel::inRole('admin')) return redirect()->route('home');
        return view('pages/admin/management/reactJumpConsolidation');
    }
}
