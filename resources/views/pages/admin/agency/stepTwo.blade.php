<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'New Booking for '.$dz->name)

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="progress-group">
                        <span class="progress-text">Booking Progress</span>
                        <span class="progress-number"><b>2</b>/3</span>
                        <div class="progress sm">
                            <div class="progress-bar progress-bar-info" style="width: 66.66%"></div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <form action="{{ route('agency.bookings.create') }}" method="post" role="form" onsubmit="submitConfirmation()">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group">
                                    <label for="dropzone" class="control-label">Dropzone</label>
                                    {{ FormFacade::text('dropzone',$dz->name, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                    {{ FormFacade::text('dropzone',$dz->id , array('class'=>'form-control','style'=>'display:none') ) }}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group">
                                    <label for="description" class="control-label" >People Quantity</label>
                                    <div class="input-group date">
                                        {{ FormFacade::number('people',$qty, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                        {{ FormFacade::text('people',$qty, array('class'=>'form-control','style'=>'display:none') ) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group">
                                    <label for="jump_date" class="control-label" data-provide="datepicker">Jump Date</label>
                                    <div id='datetimepicker3' class="input-group date">
                                        {{ FormFacade::text('jump_date',$jd->format('l d \o\f M Y'), array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                        {{ FormFacade::text('jump_date',$jd->format('d-m-Y'), array('class'=>'form-control','style'=>'display:none') ) }}
                                        <span class="input-group-addon">
                              <span class="fa fa-calendar"></span>
                            </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group">
                                    <label for="jump_time" class="control-label" >Jump Hour</label>
                                    <div id='datetimepicker3' class="input-group date">
                                        {{ FormFacade::text('jump_time',$ss->hour, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                        {{ FormFacade::text('jump_time',$ss->hour, array('class'=>'form-control','style'=>'display:none') ) }}
                                        <span class="input-group-addon">
                                      <span class="fa fa-clock-o"></span>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12 col-sm-6" style="display: none">
                                <div class="form-group">
                                    <label for="budget" class="control-label">Budget</label>
                                    {{ FormFacade::text('budget', 'NORMAL', array('class'=>'form-control', 'required'=>'required', 'value'=>'NORMAL')) }}
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group">
                                    <label for="jump_type" class="control-label" >Jump Type</label>
                                    <select name="jump_type" class="form-control" onchange="updatePrices()" id="jump">
                                        <option value="{{ $js->id }}">{{ $js->description.' - $'.$js->desired_price }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr class="dotted">
                        <h3 class="">Jumpers</h3>
                        @for($i=1; $i<=$qty; $i++)
                        @if($i==1)
                            <div class="row" style="margin: 0">
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                    <h4>Organizer</h4>
                                </div>
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('first_name'.$i, null, array('required'=>'required', 'class'=>'form-control', 'placeholder'=>'First Name')) }}
                                </div>
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('last_name'.$i, null, array('required'=>'required', 'class'=>'form-control', 'placeholder'=>'Last Name')) }}
                                </div>
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                    {{ FormFacade::email('email'.$i, null, array('required'=>'required', 'class'=>'form-control', 'placeholder'=>'Email')) }}
                                </div>
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('phone'.$i, null, array('required'=>'required', 'class'=>'form-control', 'placeholder'=>'Phone')) }}
                                </div>
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('price'.$i, null, array('class'=>'form-control','disabled'=>'disabled', 'placeholder'=>'Price', 'id'=>'price'.$i)) }}
                                    {{ FormFacade::text('price'.$i, null, array('class'=>'form-control', 'style'=>'display:none', 'placeholder'=>'Price', 'id'=>'price'.$i)) }}
                                </div>
                                <div style="display: none">
                                    <div class="form-group">
                                        {{ FormFacade::radio('is_leader', $i, true) }}
                                        <label for="leader" class="control-label">Leader</label>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row" style="margin: 0">
                                <div class="col-md-2 col-xs-12" style="padding: 0">
                                <h4>Pax #{{ $i }}</h4>
                                </div>
                                <div class="col-md-3 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('first_name'.$i, null, array('class'=>'form-control', 'placeholder'=>'First Name')) }}
                                </div>
                                <div class="col-md-3 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('last_name'.$i, null, array('class'=>'form-control', 'placeholder'=>'Last Name')) }}
                                </div>
                                <div class="col-md-4 col-xs-12" style="padding: 0">
                                    {{ FormFacade::text('price'.$i, null, array('class'=>'form-control','disabled'=>'disabled', 'placeholder'=>'Price', 'id'=>'price'.$i)) }}
                                    {{ FormFacade::text('price'.$i, null, array('class'=>'form-control', 'style'=>'display:none', 'placeholder'=>'Price', 'id'=>'price'.$i)) }}
                                </div>
                            </div>
                        @endif
                        @endfor

                        <hr class="dotted">
                        <div class="row">
                            <div class="col-xs-4 pull-left">
                                <a href="{{ URL::previous() }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                            </div>
                            <div class="col-xs-4 pull-right">
                                {{ Form::submit('Book Now!', array('class' => 'btn btn-primary btn-block btn-flat')) }}
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>
                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirm-submit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    Confirm Submit
                </div>
                <div class="modal-body">
                    Are you sure you want to submit the following details?

                    <table class="table">
                        <tr>
                            <th>Last Name</th>
                            <td id="lname"></td>
                        </tr>
                        <tr>
                            <th>First Name</th>
                            <td id="fname"></td>
                        </tr>
                    </table>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a href="#" id="submit" class="btn btn-success success">Submit</a>
                </div>
            </div>
        </div>

@endsection

@section('page-scripts')

    <script src="{{ asset('bower_components/moment/moment.js') }}"></script>
    <script>
        $(function () {
            qty = {!! $qty !!};
            for(i=1;i<=qty;i++){
                $("#price"+i).val('N/A');
            }

            updatePrices();
        });


        function updatePrices(){
            var e = document.getElementById("jump").value;

            $.ajax({url: "/admin/api/v1/bookings/{!! $dz->id !!}/jump/"+e,
                success: function(result){
                    qty = {!! $qty !!};
                    for(i=1;i<=qty;i++){
                        $("#price"+i).val(result.desired_price);
                    }
                },
                error: function(result){
                    alert("There was an Error");
                }
            });
        }

        function updatePrice(id){
            var e = document.getElementById("jump").value;

            $.ajax({url: "/admin/api/v1/bookings/{!! $dz->id !!}/jump/"+e,
                success: function(result){
                    $("#price"+id).val(result.desired_price);

                },
                error: function(result){
                    alert("There was an Error");
                }
            });
        }

        function updatePromos(select,id){
            var e = document.getElementById(select).value;
            if(e == "0"){
                updatePrice(id);
                return;
            }
            $.ajax({url: "/admin/api/v1/bookings/{!! $dz->id !!}/offer/"+e,
                success: function(result){
                    $("#price"+id).val(result.price);
                },
                error: function(result){
                    alert("There was an Error");
                }
            });
        }

        function submitConfirmation (){
            fee = {{ \Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->is_partner_commission }};
            if($ee!=0){
                return confirm('Please, Confirm that you have received the commission of: \n$'+fee+' MXN');
            }
        }

    </script>
@endsection