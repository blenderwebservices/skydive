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

class ApiService extends Controller
{
  public function apiGetSellerTypes(Request $request) {
    return [
      'OFFICE',
      'PARTNER',
    ];
  }

  public function apiGetSellers(Request $request) {
    $type = $request->query('userType', 'INTERNAL');
    switch ($type) {
      case 'PARTNER':
      return User::whereNotNull('is_partner')->get(['id', 'first_name', 'last_name']);
      case 'OFFICE':
      default:
        return User::whereNull('is_partner')->get(['id', 'first_name', 'last_name']);
    }
  }
  
  public function apiGetDropzones() {
    return Dropzone::all(['id', 'name', 'description']);
  }

  public function apiGetCharts() {}
}