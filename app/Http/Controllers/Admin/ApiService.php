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
    public function apiGetSellerTypes(Request $request)
    {
        return [
            'ALL-STAFF',
            'STAFF-SELLER',
            'PARTNER',
        ];
    }

    public function apiGetSellers(Request $request)
    {
        $type = $request->query('sellerType');
        switch ($type) {
            case 'PARTNER':
                return User::whereNotNull('is_partner')->get(['id', 'first_name', 'last_name']);
            case 'ALL-STAFF':
                return User::whereNull('is_partner')->get(['id', 'first_name', 'last_name']);
            case 'STAFF-SELLER':
                $users =  User::whereNull('is_partner')->get(['id', 'first_name', 'last_name']);

                $users = $users->filter(function ($value, $key) {
                    $sentinelUser = Sentinel::findById($value->id);
                    if ($sentinelUser->inRole('staff-seller')) {
                        return true;
                    } else {
                        return false;
                    }
                });
                return $users->flatten();
            default:
                return User::whereNull('deleted_at')->get(['id', 'first_name', 'last_name']);
        }
    }

    public function apiGetDropzones()
    {
        return Dropzone::all(['id', 'name', 'description']);
    }

    public function apiBookingData(Request $request)
    {

        // Date Handling
        $dateType = $request->query('dateType', null);
        $from = $request->query('fromDate', Carbon::now()->subDays(7)->format('Y-m-d'));
        $to = $request->query('toDate', Carbon::now()->format('Y-m-d'));
        $from = Carbon::parse($from)->setTime(0, 0, 0);
        $to = Carbon::parse($to)->setTime(23, 59, 59);

        // Query Parse
        $dropzone = $request->query('dropzone', null);
        $seller = $request->query('seller', null);
        $userType = $request->query('sellerType', null);

        // Compose Query
        $bookingsTable = Booking::where('budget', '<>', 'ONLINE BOOKING')
            ->where('is_pending', false);

        if ($dateType) {
            $bookingsTable->whereBetween($dateType, [$from, $to]);
        }
        if ($dropzone != null) {
            $bookingsTable->where('dropzone_id', $dropzone);
        }
        if ($seller != null) {
            $bookingsTable->where('seller_id', $seller);
        }

        // Retrive Data
        $bookings = $bookingsTable->get();

        // Filter Per Seller Type
        $results = $results->filter(function ($value, $key) use ($userType) {
            $type = $this->obtainSellerType($value->seller_id);
            if ($type == $userType) {
                return true;
            } else {
                return false;
            }
        });

        return ["total" => $results->count(), "bookings" => $results];
    }

    public function apiGetGeneralMetrics(Request $request)
    {

        // Date Handling
        $dateType = $request->query('dateType', 'created_at');
        $from = $request->query('fromDate', Carbon::now()->subDays(7));
        $to = $request->query('toDate', Carbon::now());
        $from = Carbon::parse($from)->setTime(0, 0, 0);
        $to = Carbon::parse($to)->setTime(23, 59, 59);

        // Fetch Query Parameters
        $dropzone = $request->query('dropzone', null);
        $seller = $request->query('seller', null);
        $sellerType = $request->query('sellerType', null);
        $dataType = $request->query('dataType', 'PAX');

        // Build DB Query
        $bookingsTable = Booking::where('is_pending', false);

        if ($dateType != null) {
            if ($dateType === 'deleted_at') {
                $bookingsTable->withTrashed();
                $bookingsTable->whereBetween($dateType, [$from, $to]);
            } else if ($dateType === 'updated_at') {
                $bookingsTable->whereRaw('updated_at > created_at');
                $bookingsTable->whereBetween($dateType, [$from, $to]);
            } else {
                $bookingsTable->whereNull('deleted_at');
                $bookingsTable->whereBetween($dateType, [$from, $to]);
            }
        }

        if ($dropzone != null) {
            $bookingsTable->where('dropzone_id', $dropzone);
        }
        if ($seller != null) {
            $bookingsTable->where('seller_id', $seller);
        }

        /**
         * Filter:
         *
         * STAFF
         * DIVER
         * FREQUENT
         */
        $bookingsTable->where('budget', '<>', 'STAFF');
        $bookingsTable->where('budget', '<>', 'DIVER');
        $bookingsTable->where('budget', '<>', 'FREQUENT');

        // Fetch Eloquent Data
        $bookings = $bookingsTable->get();

        /**
         * [
         *  consolidated: {
         *    dropzones,
         *    sellers,
         *    bookings,
         *    pax,
         *    confirmed0,
         *    confirmed1,
         *    confirmed2,
         *    confirmed3,
         *  },
         *  statsPerDropzone: {
         *  },
         *  statsPerSeller: {
         *    sellerId,
         *    sellerEmail,
         *    sellerName,
         *    totalBookings,
         *    totalPax,
         *    confirmed0,
         *    confirmed1,
         *    confirmed2,
         *    confirmed3,
         *  }
         * ]
         */

        // Base Response Elements
        $results = [];
        $totals = [
            'dropzones' => ($dropzone == null) ? 3 : 1,
            'sellers' => 0,
            'bookings' => $bookings->count(),
            'pax' => 0,
            'confirmed0' => 0,
            'confirmed1' => 0,
            'confirmed2' => 0,
            'confirmed3' => 0,
        ];

        // Filling Response
        foreach ($bookings as $booking) {
            $userExistsInArray = $this->customArraySearch($results, $booking->seller->id);
            $userIsCorrectSellerType = $this->correctSellerType($sellerType, $booking->seller_id);
            if (!$userIsCorrectSellerType) {
                continue;
            }

            $paxCount = $booking->customers->count();
            $amountOfBookingOrPax = ($dataType == 'BOOKINGS') ? 1 : $paxCount;

            $totals["confirmed0"] += ($booking->is_confirmed == 0) ? $amountOfBookingOrPax : 0;
            $totals["confirmed1"] += ($booking->is_confirmed == 1) ? $amountOfBookingOrPax : 0;
            $totals["confirmed2"] += ($booking->is_confirmed == 2) ? $amountOfBookingOrPax : 0;
            $totals["confirmed3"] += ($booking->is_confirmed == 3) ? $amountOfBookingOrPax : 0;

            // TODO $totals["dropzones"] += 1;
            $totals["pax"] += $paxCount;

            if ($userExistsInArray != null) {
                for ($i = 0; $i < count($results); $i++) {
                    if ($results[$i]["sellerId"] == $userExistsInArray["sellerId"]) {
                        $results[$i]["totalBookings"]++;
                        $results[$i]["totalPax"] += $booking->customers->count();
                        $results[$i]["confirmed0"] += ($booking->is_confirmed == 0) ? $amountOfBookingOrPax : 0;
                        $results[$i]["confirmed1"] += ($booking->is_confirmed == 1) ? $amountOfBookingOrPax : 0;
                        $results[$i]["confirmed2"] += ($booking->is_confirmed == 2) ? $amountOfBookingOrPax : 0;
                        $results[$i]["confirmed3"] += ($booking->is_confirmed == 3) ? $amountOfBookingOrPax : 0;
                    }
                }
            } else {
                $data = [
                    'sellerId' => $booking->seller->id,
                    'sellerEmail' => $booking->seller->email,
                    'sellerName' => $booking->seller->first_name . ' ' . $booking->seller->last_name,
                    'sellerType' => $this->obtainSellerType($booking->seller_id),
                    'totalBookings' => 1,
                    'totalPax' => $booking->customers->count(),
                    'confirmed0' => ($booking->is_confirmed == 0) ? $amountOfBookingOrPax : 0,
                    'confirmed1' => ($booking->is_confirmed == 1) ? $amountOfBookingOrPax : 0,
                    'confirmed2' => ($booking->is_confirmed == 2) ? $amountOfBookingOrPax : 0,
                    'confirmed3' => ($booking->is_confirmed == 3) ? $amountOfBookingOrPax : 0,
                ];

                $totals["sellers"] += 1;
                array_push($results, $data);
            }
        }

        return ['consolidated' => $totals, 'statsPerDropzone' => [], 'statsPerSeller' => $results];
    }

    public function apiMetricsForCharts(Request $request)
    {

        // Date Handling
        $dateType = strtolower($request->query('dateType', 'created_at'));
        $from = $request->query('fromDate', Carbon::now()->subDays(7));
        $to = $request->query('toDate', Carbon::now());
        $from = Carbon::parse($from)->setTime(0, 0, 0);
        $to = Carbon::parse($to)->setTime(23, 59, 59);

        // Fetch Query Parameters
        $dropzone = $request->query('dropzone', null);
        $seller = $request->query('seller', null);
        $sellerType = $request->query('sellerType', null);
        $dataType = $request->query('dataType', 'PAX');

        /*
       * Build DB Query
       */
        $bookingsTable = Booking::where('is_pending', false);

        if ($dateType != null) {
            if ($dateType === 'deleted_at') {
                $bookingsTable->withTrashed();
                $bookingsTable->whereBetween($dateType, [$from, $to]);
            } else if ($dateType === 'updated_at') {
                $bookingsTable->whereRaw('updated_at > created_at');
                $bookingsTable->whereBetween($dateType, [$from, $to]);
            } else {
                $bookingsTable->whereNull('deleted_at');
                $bookingsTable->whereBetween($dateType, [$from, $to]);
            }
        }

        if ($dropzone != null) {
            $bookingsTable->where('dropzone_id', $dropzone);
        }
        if ($seller != null) {
            $bookingsTable->where('seller_id', $seller);
        }

        /**
         * Filter:
         *
         * STAFF
         * DIVER
         * FREQUENT
         */
        $bookingsTable->where('budget', '<>', 'STAFF');
        $bookingsTable->where('budget', '<>', 'DIVER');
        $bookingsTable->where('budget', '<>', 'FREQUENT');

        // Fetch Eloquent Data
        $bookings = $bookingsTable->get();
        Log::info(json_encode(array('bookings' => $bookings, 'dateType' => $dateType)));

        /**
         *    {
         *      labels: [
         *        'dates', 'for', 'the', 'data', 'sets',
         *      ],
         *      datasets: [ // Array of Seller bookings per day
         *        {
         *          sellerId: '',
         *          label: '',
         *          totalCount: 0,
         *          data: [0, 10, 8, 7, 9, 2, 1],
         *        }
         *      ]
         *    },
         */

        // Base Response Elements
        $results = [];
        $labels = [];
        $datasets = [];

        /**
         * Fill Date Labels
         */

        $tempDate = $from->copy();
        for ($i = 0; $i <= $from->diffInDays($to); $i++) {
            array_push($labels, $tempDate->toDateString());
            $tempDate->addDay();
        }

        // foreach($bookings as $booking) {
        //   $dateTypeSelected = ($dateType == 'created_at') ? $booking->created_at->format('Y-m-d') : $booking->jump_date->format('Y-m-d');
        //   $dateExistsInLabelsArray = $this->customDateArraySearch($labels, $dateTypeSelected);
        //   if ($dateExistsInLabelsArray == null || count($labels) == 0) {
        //     array_push($labels, $dateTypeSelected);
        //   }
        // }
        /** Fill Data Sets */
        foreach ($bookings as $booking) {
            // Validate if User is Correct Seller Type Depeding on Query
            $userIsCorrectSellerType = $this->correctSellerType($sellerType, $booking->seller_id);
            if (!$userIsCorrectSellerType) {
                continue;
            }

            // Validate if User is already in the datasets array
            $userExistsInArray = $this->customArraySearch($datasets, $booking->seller_id);

            // If it doesn't exist on array
            if ($userExistsInArray == null) {
                // Create a new Dataset
                $sellerId = $booking->seller_id;
                $newSeller = [
                    'sellerId' => $booking->seller_id,
                    'sellerType' => $this->obtainSellerType($booking->seller_id),
                    'label' => $booking->seller->email,
                    'totalCount' => 0,
                    'data' => [],
                ];

                foreach ($labels as $label) {
                    $countForTheDay = $this->obtainBookingsOrPaxCount($bookings, $label, $sellerId, $dataType, $dateType);
                    array_push($newSeller['data'], $countForTheDay);
                    $newSeller['totalCount'] += $countForTheDay;
                }

                // Add it to the array
                array_push($datasets, $newSeller);
            }
        }

        return ['labels' => $labels, 'datasets' => $datasets];
    }

    public function apiGetBookingsList(Request $request, $iDz, $date = null)
    {
        // Date Handling
        $dateType = 'jump_date';
        $date = ($date == null) ? Carbon::now()->format('Y-M-D') : $date;

        // Fetch Query Parameters
        $dropzone = $request->query('dropzone', $iDz);

        /*
      * Build DB Query
      */
        $bookingsTable = Booking::whereNull('deleted_at');
        $bookingsTable->where('is_pending', false);
        $bookingsTable->where('jump_date', $date);
        $bookingsTable->where(function ($query) {
            $query->where('customers_jumped', false)->orWhereNull('customers_jumped');
        });

        if ($dropzone != 0) {
            $bookingsTable->where('dropzone_id', $dropzone);
        }

        // Fetch Eloquent Data
        $bookings =
            $bookingsTable
            ->with(['customers', 'seller', 'dropzone', 'payments'])
            ->orderBy('booking.jump_time')
            ->get();

        return $bookings;
    }

    public function apiPostUpdateCustomerStatus(Request $request)
    {
        $jsonArray = $request->json()->all();

        $notUpdated = [];
        $errors = [];
        $updated = [];
        foreach ($jsonArray as $booking) {
            $found = Booking::find($booking["id"]);

            if ($found == null) {
                array_push($notUpdated, $booking);
            };

            try {
                $found->customers_jumped = $booking["customers_jumped"];
                $found->customers_qty = $booking["customers_qty"];
                $found->update();
            } catch (Exception $e) {
                array_push($notUpdated, $booking);
                continue;
            }
            array_push($updated, array("id" => $found->id, "code" => $found->code, "customers_jumped" => $found->customers_jumped));
        }

        return json_encode(array("errors" => $errors, "notUpdated" => $notUpdated, "updated" => $updated));
    }

    public function customArraySearch($array, $idToFind)
    {
        for ($i = 0; $i < count($array); $i++) {
            if ($array[$i]["sellerId"] == $idToFind) {
                return $array[$i];
            }
        }
        return null;
    }

    public function customDateArraySearch($array, $dateToFind)
    {
        for ($i = 0; $i < count($array); $i++) {
            if ($array[$i] == $dateToFind) {
                return $array[$i];
            }
        }
        return null;
    }

    public function correctSellerType($sellerType, $IdOfSellerToValidate)
    {

        $user = Sentinel::findById($IdOfSellerToValidate);
        if (!$user) {
            return false;
        }

        switch ($sellerType) {
            case 'STAFF-SELLER':
                if ($user->is_partner) {
                    return false;
                }
                if ($user->inRole('staff-seller')) {
                    return true;
                } else {
                    return false;
                }

            case 'PARTNER':
                if ($user->is_partner) {
                    return true;
                } else {
                    return false;
                }

            case 'ALL-STAFF':
                if ($user->is_partner == null or $user->is_partner == false) {
                    return true;
                } else {
                    return false;
                }

            default:
                return true;
        }
    }

    public function obtainSellerType($sellerId)
    {
        /**
         * Partner
         *
         * Not Partner
         *  Get Role
         */

        $user = Sentinel::findById($sellerId);

        if (!$user) {
            return 'UNKNOWN';
        }
        if ($user->is_partner) {
            return 'PARTNER';
        }

        $types = ' ';
        foreach ($user->roles()->get() as $role) {
            $types .= ' ' . $role->slug;
        }
        return trim(strtoupper($types));
    }

    public function obtainSellerLabel($booking)
    {
        if ($booking->budget == 'ONLINE') {
            return 'ONLINE';
        }
        if ($booking->budget == 'SS') {
            return 'SECOND JUMP';
        }

        return $booking->seller->first_name . ' ' . $booking->seller->last_name;
    }

    public function obtainBookingsOrPaxCount($bookingsCollection, $currentDateLabel, $sellerId, $dataTypeQuery, $dateOption)
    {

        $filteredBookings = $bookingsCollection->filter(function ($item, $key) use ($currentDateLabel, $sellerId, $dateOption) {
            if ($item[$dateOption]->format('Y-m-d') == $currentDateLabel && $item['seller_id'] == $sellerId) {
                return true;
            }
            return false;
        });

        switch ($dataTypeQuery) {
            case 'BOOKINGS':
                return $filteredBookings->count();
            case 'JUMPED_PAX':
                return $filteredBookings->reduce(function ($carry, $item) {
                    if ($item->customers_jumped != null && $item->customers_jumped != false) {
                        return ($item->customers_qty != null) ? $carry + $item->customers_qty : $carry;
                    } else {
                        return $carry;
                    }
                }, 0);
            default:
                return $filteredBookings->reduce(function ($carry, $item) {
                    return $carry + $item->customers->count();
                }, 0);
        }
    }
}
