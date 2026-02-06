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
                    {!! FormFacade::open(array('route' => 'bookings.createData2'), ['role'=> 'form']) !!}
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
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="budget" class="control-label">Budget</label>
                                {{ FormFacade::text('budget', 'NORMAL', array('class'=>'form-control', 'required'=>'required', 'value'=>'NORMAL')) }}
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="jump_type" class="control-label" >Jump Type</label>
                                <select name="jump_type" class="form-control" onchange="updatePrices()" id="jump">
                                    @foreach($js as $j)
                                        <option value="{{ $j->id }}">{{ $j->description.' - $'.$j->office_price }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr class="dotted">
                    <h3 class="">Jumpers</h3>
                    @for($i=1; $i<=$qty; $i++)
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-responsive">
                                    <tr>
                                        <td>#{{ $i }}</td>
                                        <td>
                                            {{ FormFacade::text('first_name'.$i, null, array('class'=>'form-control', 'placeholder'=>'First Name')) }}
                                        </td>
                                        <td>
                                            {{ FormFacade::text('last_name'.$i, null, array('class'=>'form-control', 'placeholder'=>'Last Name')) }}
                                        </td>
                                        <td>
                                            {{ FormFacade::email('email'.$i, null, array('class'=>'form-control', 'placeholder'=>'Email')) }}
                                        </td>
                                        <td>
                                            {{ FormFacade::text('phone'.$i, null, array('class'=>'form-control', 'placeholder'=>'Phone', 'pattern'=>'\b\d{2}[-. ]?\d{1}[-. ]?\d{3}[-. ]?\d{4}\b', 'title'=>'El número es invalido')) }}
                                        </td>
                                        <td>
                                            <select class="form-control" name="offer{{$i}}" id="offer{{$i}}" onchange="updatePromos('offer{{$i}}',{{$i}})">
                                                <option selected="selected" value="0">N/A</option>
                                                @foreach($dz->offers as $o)
                                                    <option value="{{ $o->id }}"> {{ '('.$o->code.') '.$o->description.' - $'.$o->price }} </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            {{ FormFacade::text('price'.$i, null, array('class'=>'form-control', 'placeholder'=>'Price', 'id'=>'price'.$i)) }}
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                @if($i==1)
                                                    {{ FormFacade::radio('is_leader', $i, true) }}
                                                @else
                                                    {{ FormFacade::radio('is_leader', $i) }}
                                                @endif
                                                <label for="leader" class="control-label">Leader</label>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    @endfor

                    <hr class="dotted">
                    <div class="form-group">
                        <label for="comments" class="control-label">Comments</label>
                        {{ FormFacade::textarea('comments',null, array('class'=>'form-control') ) }}
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ URL::previous() }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4">
                            <div class="checkbox pull-right">
                                <label style="background-color: yellow; color: darkred; font-weight: bold;">
                                    <input type="checkbox" class="" name="express" value="express-booking">Mark as Express Booking
                                </label>
                            </div>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Continue', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
                        </div>
                        <!-- /.col -->
                    </div>
                    {!! FormFacade::close() !!}
                </div>
                <!-- /.box-body -->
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
                        $("#price"+i).val(result.office_price);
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
                    $("#price"+id).val(result.office_price);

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

    </script>
@endsection