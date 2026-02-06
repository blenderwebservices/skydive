<?php

namespace App\Http\Controllers\Admin;

use App\Dropzone;
use App\Booking;
use App\Jump;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use phpDocumentor\Reflection\Types\Array_;

class RestBookings extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($dz, $date)
    {
        $dropzone = Dropzone::find($dz);
        if ($dropzone==null) {
            return response('Dropzone Not Found', 404);
        }

        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $schedules = $dropzone->exceptions()->where('date', $mydate)->orderBy('hour')->get(['id','hour','capacity']);

        if ($schedules->count()>0) {
            $collectSchedules = collect($schedules)
                ->filter(
                    function ($item) use ($dropzone, $mydate) {
                        $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                        if (($exception->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour))>0) {
                            return $item;
                        }
                    }
                )
                ->each(
                    function ($item) use ($dropzone, $mydate) {
                        $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                        if ($exception!=null) {
                            $item['availability'] = $exception->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                        } else {
                            $item['availability'] = $item->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                        }
                    }
                );
            $myarray = array();
            foreach ($collectSchedules as $c) {
                array_push($myarray, $c);
            }
            return $myarray;
        }

        $schedules = $dropzone->schedules()->where('day_week', $days[$mydate->dayOfWeek])->get(['day_week','hour','capacity']);
        $collectSchedules = collect($schedules)
            ->filter(
                function ($item) use ($dropzone, $mydate) {
                    $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                    if ($exception!=null) {
                        return $exception->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour)>0;
                    } else {
                        return $item->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour)>0;
                    }
                }
            )
            ->filter(
                function ($item) use ($dropzone, $mydate) {
                    $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                    if ($exception!=null) {
                        return $item;
                    } else {
                        return $item->pivot->is_enabled==true;
                    }
                }
            )
            ->each(
                function ($item) use ($dropzone, $mydate) {
                    $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                    if ($exception!=null) {
                        $item['availability'] = $exception->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                    } else {
                        $item['availability'] = $item->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                    }
                }
            );

        $myarray = array();
        foreach ($collectSchedules as $c) {
            array_push($myarray, $c);
        }
        return $myarray;
    }

    public function indexAdmin($dz, $date)
    {
        $dropzone = Dropzone::find($dz);
        if ($dropzone==null) {
            return response('Dropzone Not Found', 404);
        }

        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $schedules = $dropzone->exceptions()->where('date', $mydate)->orderBy('hour')->get(['id','hour','capacity']);
        if ($schedules->count()>0) {/*
            $collectSchedules = collect($schedules)
                ->filter(
                    function ($item) use ($dropzone,$mydate) {
                        $exception = $dropzone->exceptions()->where('date',$mydate)->where('hour',$item->hour)->first();
                        if(($exception->capacity-$dropzone->getBookingsPaxHours($mydate,$item->hour))>0){
                            return $item;
                        }
                    })
                ->each(
                    function ($item) use ($dropzone,$mydate){
                        $exception = $dropzone->exceptions()->where('date',$mydate)->where('hour',$item->hour)->first();
                        if($exception!=null){
                            $item['availability'] = $exception->capacity-$dropzone->getBookingsPaxHours($mydate,$item->hour);
                        }else{
                            $item['availability'] = $item->capacity-$dropzone->getBookingsPaxHours($mydate,$item->hour);
                        }
                    });
            $myarray = array();
            foreach ($collectSchedules as $c){
                array_push($myarray,$c);
            }
            return $myarray;*/
            return $schedules;
        }

        $schedules = $dropzone->schedules()
            ->where('day_week', $days[$mydate->dayOfWeek])
            /*->where('capacity','!=',0)*/
            ->orderBy('hour')
            ->get(['day_week','hour','capacity']);

        $myarray = array();
        foreach ($schedules as $c) {
            array_push($myarray, $c);
        }
        return $myarray;
    }

    public function indexPeople($dz, $date, $people)
    {
        $dropzone = Dropzone::find($dz);
        if ($dropzone==null) {
            return response('Dropzone Not Found', 404);
        }

        $days = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        $mydate = Carbon::parse($date);

        $schedules = $dropzone->exceptions()->where('date', $mydate)->get(['hour','capacity']);
        if ($schedules->count()<=0) {
            $schedules = $dropzone->schedules()->where('day_week', $days[$mydate->dayOfWeek])->orderBy('hour')->get(['day_week','hour','capacity']);
        }

        $collectSchedules = collect($schedules)
            ->filter(
                function ($item) use ($dropzone, $mydate, $people) {
                    $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                    if ($exception!=null) {
                        return $exception->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour)>0;
                    } else {
                        $diff = $item->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                        return ($diff>0) and ($diff>=$people);
                    }
                }
            )
            ->filter(
                function ($item) use ($dropzone, $mydate) {
                    $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                    if ($exception!=null) {
                        return $item;
                    } else {
                        return $item->pivot->is_enabled==true;
                    }
                }
            )
            ->each(
                function ($item) use ($dropzone, $mydate) {
                    $exception = $dropzone->exceptions()->where('date', $mydate)->where('hour', $item->hour)->first();
                    if ($exception!=null) {
                        $item['availability'] = $exception->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                    } else {
                        $item['availability'] = $item->capacity-$dropzone->getBookingsPaxHours($mydate, $item->hour);
                    }
                }
            );

        $myarray = array();
        foreach ($collectSchedules as $c) {
            array_push($myarray, $c);
        }
        return $myarray;
    }
    /**
     * JUMPS
     */
    public function getAjaxJump($jid)
    {
        $j = Jump::find($jid);
        if ($j==null) {
            return response('Jump not Found', 404);
        }
        return $j;
    }

    public function ajaxDropzoneJumps($did, $jid)
    {
        $d = Dropzone::find($did);
        if ($d==null) {
            return response('Dz not Found', 404);
        }

        $j = $d->jumps()->where('jump_id', $jid)->first();
        if ($j==null) {
            return response('Jump not Found', 404);
        }

        return $j;
    }

    public function ajaxDropzoneOffers($did, $oid)
    {
        $d = Dropzone::find($did);
        if ($d==null) {
            return response('Dz not Found', 404);
        }

        $o = $d->offers()->where('offer_id', $oid)->first();
        if ($o==null) {
            return response('Offer not Found', 404);
        }

        return $o;
    }

    public function getBookingsFromCode4App($code)
    {
        if ($code==null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
      // build your second collection with a subset of attributes. this new
      // collection will be a collection of plain arrays, not Users models.
      //$bookingSubset = $bookings->map(function ($booking) {
      //     return collect($booking->toArray())
      //         ->only(['dropzone_id','code','jump_date','jump_time','budget','is_pending', 'org_name','org_phone','org_email','is_confirmed']);
      //         ->all();
      // });
        if ($bookings->count() == 0) {
            return response('Not Found', 404);
        };
        // Recuperar el nombre de zona e integrarlo
        $idDropZone = $bookings->dropzone_id;
        $DropZone = Dropzone::find($idDropZone);
        if ($DropZone == null) {
            $nameDropZone = "*** Not Found ***";
        } else {
            $nameDropZone = $DropZone->name;
        }
        

        // agregar los campos de tipo datetime en formato date DD/MM/YYYY
        // jump_date sera jump_date_dmy
        // created_at sera created_at_dmy
        // updated_at sera updated_at_dmy
        $d = substr($bookings->jump_date, 0, 10);
        $jumpDateDMY    = substr($d, 8, 2) . '/' . substr($d, 5, 2) . '/' . substr($d, 0, 4);
        $d = substr($bookings->created_at, 0, 10);
        $createdAtDMY   = substr($d, 8, 2) . '/' . substr($d, 5, 2) . '/' . substr($d, 0, 4);
        $d = substr($bookings->updated_at, 0, 10);
        $updatedAtDMY     = substr($d, 8, 2) . '/' . substr($d, 5, 2) . '/' . substr($d, 0, 4);

        $arrayExtraFields = compact('nameDropZone', 'jumpDateDMY', 'createdAtDMY', 'updatedAtDMY');
        $arrayBooking = $bookings->toArray();
        $arrayFinal = array_merge($arrayExtraFields, $arrayBooking);

        return response()->json($arrayFinal);
    }

    public function getBookingsInvitesFromCode4App($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        $invites = $bookings->customers()->get();

      // build your second collection with a subset of attributes. this new
      // collection will be a collection of plain arrays, not Users models.
      // $bookingSubset = $bookings->map(function ($booking) {
      //     return collect($booking->toArray())
      //         ->only(['jump_date', 'org_name', 'dropzone_id'])
      //         ->all();
      // });
        // $result = array(["booking" => $bookings, "invites" => $invites]);
        // $resultjson = json_encode($result);
        if ($invites->count() == 0) {
            return response('Not Found', 402);
        };
        return response()->json($invites->toArray());
    }

    public function getBookingsPaymentsFromCode4App($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        $payments = $bookings->payments()->get();

        if ($payments->count() == 0) {
            return response('Not Found', 402);
        };
        return response()->json($payments->toArray());
    }

    public function getBookingsPaymentsFromCode4Divers($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        $invitaciones = $bookings->payments()->where('type', 'INVITACION')->get();
        $redenciones = $bookings->payments()->where('type', 'REDENCION')->get();

        if ($invitaciones == null) {
            $countInvitaciones = 0;
        } else {
            $countInvitaciones = $invitaciones->count();
        }

        if ($redenciones == null) {
            $countRedenciones = 0;
        } else {
            $countRedenciones = $redenciones->count();
        }
        
        if (($countInvitaciones > 0) && ($countRedenciones > 0)) {
            $arrayAmigos = array_merge($invitaciones->toArray(), $redenciones->toArray());
        } else if (($countInvitaciones > 0) && ($countRedenciones == 0)) {
                $arrayAmigos = $invitaciones->toArray();
        } else if (($countInvitaciones == 0) && ($countRedenciones > 0)) {
                    $arrayAmigos = $redenciones->toArray();
        } else {
            return response('Sin Invitaciones ni Redenciones', 402);
        }
            
        
        return response()->json($arrayAmigos);
    }
    public function getBookingsRedimidosFromCode4Divers($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
    
        $redenciones = $bookings->payments()->where('type', 'REDENCION')->get();


        if ($redenciones == null) {
            $countRedenciones = 0;
        } else {
            $countRedenciones = $redenciones->count();
        }

            
   
        if ($countRedenciones > 0) {
            $arrayAmigos = $redenciones->toArray();
        } else {
            return response('Sin Redenciones', 402);
        }
            
        
        return response()->json($arrayAmigos);
    }

    public function getBookingsxRedimirFromCode4Divers($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        $invitaciones = $bookings->payments()->where('type', 'INVITACION')->get();

        if ($invitaciones == null) {
            $countInvitaciones = 0;
        } else {
            $countInvitaciones = $invitaciones->count();
        }
        
        if ($countInvitaciones > 0) {
            $arrayAmigos = $invitaciones->toArray();
        } else {
             return response('Sin Invitaciones', 402);
        }
        
        return response()->json($arrayAmigos);
    }

    public function getBookingsTotalsFromCode4App($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        if ($bookings == null) {
            return response('Not Found', 402);
        }
        $payments = $bookings->payments()->get();
        $invites = $bookings->customers()->get();

        if ($payments->count() == 0) {
            $totalabonos=0;
        };
        if ($invites->count() == 0) {
            $totalapagar=0;
        };
        //fecha del salto
        $fechaDelSalto = substr($bookings->jump_date, 0, 10);
        
        //dias para el salto
        $created = Carbon::createFromDate(
            intval(substr($fechaDelSalto, 0, 4)),
            intval(substr($fechaDelSalto, 5, 2)),
            intval(substr($fechaDelSalto, 8, 2))
        );
        $now = \Carbon\Carbon::now();
        if ($now->greaterThanOrEqualTo($created)) {
            $vigencia = 'CADUCADO';
        } else {
            $vigencia = 'VIGENTE';
        }
        $diasParaElSalto = $now->diffInDays($created);

        $TotalxPagar = $invites->sum('pivot.has_price');
        $TotalAbonos = $payments->sum('amount');
        //NumInvitados
        $numInvitadosQueAceptaron = $payments->where('type', 'INVITACION')->count();
        $DiferenciaxPagar = $TotalxPagar - $TotalAbonos;
        $is_confirmed = $bookings->is_confirmed;
        $is_pending = $bookings->is_pending;
        $budget = $bookings->budget;
        $org_name = $bookings->org_name;
        $array_name = explode(" ", $org_name);
        $first_name = $array_name[0];

        return compact(
            'code',
            'first_name',
            'org_name',
            'fechaDelSalto',
            'vigencia',
            'diasParaElSalto',
            'numInvitadosQueAceptaron',
            'TotalxPagar',
            'TotalAbonos',
            'DiferenciaxPagar',
            'budget',
            'is_confirmed',
            'is_pending'
        );
    }

    public function getBookingsTotalsFromCode4Divers($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        if ($bookings == null) {
            return response('Not Found', 402);
        }
        $payments = $bookings->payments()->get();
        $invites = $bookings->customers()->get();

        if ($payments->count() == 0) {
            $totalabonos=0;
        };
        if ($invites->count() == 0) {
            $totalapagar=0;
        };
        //fecha del salto
        $fechaDelSalto = substr($bookings->jump_date, 0, 10);
        
        //dias para el salto
        $created = Carbon::createFromDate(
            intval(substr($fechaDelSalto, 0, 4)),
            intval(substr($fechaDelSalto, 5, 2)),
            intval(substr($fechaDelSalto, 8, 2))
        );
        $now = \Carbon\Carbon::now();
        if ($now->greaterThanOrEqualTo($created)) {
            $vigencia = 'CADUCADO';
        } else {
            $vigencia = 'VIGENTE';
        }
        $diasParaElSalto = $now->diffInDays($created);

        $TotalxPagar = $invites->sum('pivot.has_price');
        $TotalAbonos = $payments->sum('amount');
        //NumInvitados
        $totalRedenciones = $payments->where('type', 'REDENCION')->count();
        $totalTicketsxRedimir = $payments->where('type', 'INVITACION')->count();
        $totalAmigos =  $totalTicketsxRedimir + $totalRedenciones;

        $DiferenciaxPagar = $TotalxPagar - $TotalAbonos;
        $is_confirmed = $bookings->is_confirmed;
        $is_pending = $bookings->is_pending;
        $budget = $bookings->budget;
        $org_name = $bookings->org_name;
        $array_name = explode(" ", $org_name);
        $first_name = $array_name[0];

        return compact(
            'code',
            'first_name',
            'org_name',
            'fechaDelSalto',
            'vigencia',
            'diasParaElSalto',
            'totalRedenciones',
            'totalTicketsxRedimir',
            'totalAmigos',
            'TotalxPagar',
            'TotalAbonos',
            'DiferenciaxPagar',
            'budget',
            'is_confirmed',
            'is_pending'
        );
    }


    public function getBookingsFromCode($code)
    {
        if ($code == null) {
            return response('Not Found', 402);
        }

      // get your main collection with all the attributes...
        $bookings = Booking::where('code', $code)->first();
        //$invites = $bookings->customers()->get();
      // build your second collection with a subset of attributes. this new
      // collection will be a collection of plain arrays, not Users models.
      // $bookingSubset = $bookings->map(function ($booking) {
      //     return collect($booking->toArray())
      //         ->only(['jump_date', 'org_name', 'dropzone_id'])
      //         ->all();
      // });
        //$result = array(["booking" => $bookings, "invites" => $invites]);
        //$resultjson = json_encode($result);
        //dd($resultjson);
         //return json_encode($result);
        // return response()->json($bookings->toArray());
        if ($bookings->count() == 0) {
            return response('Not Found', 404);
        };
        return json_encode($bookings->toArray());
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function sendMessage($message, $segments, $filters)
    {
            
        $content = array(
        "en" => $message
        );
        
        $hashes_array = array();
        
        array_push($hashes_array, array(
        "id" => "like-button",
        "text" => "Like",
        "icon" => "http://i.imgur.com/N8SN8ZS.png",
        "url" => "https://skydivecuautla.com"
        ));
        
        array_push($hashes_array, array(
        "id" => "like-button-2",
        "text" => "Like2",
        "icon" => "http://i.imgur.com/N8SN8ZS.png",
        "url" => "https://skydivecuautla.com"
        ));
        
        $fields = array(
        'app_id' => "7b9c9fb7-244d-457c-a6b0-5b4aedce08d3",
        'included_segments' => array(
        'All'
        ),
        'data' => array(
        "foo" => "bar"
        ),
        'contents' => $content,
        'web_buttons' => $hashes_array
        );
        
        $fields = json_encode($fields);
        //print("\nJSON sent:\n");
        print($fields);
        
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json; charset=utf-8',
        'Authorization: Basic YjdjYWMwMTctZDM1MS00YWY2LTkxNzgtZDRiM2Y2Yjc4ZjU4'
        ));
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }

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
    public function show($date)
    {
        Carbon::parse($date);


        return response()->json();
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
}
