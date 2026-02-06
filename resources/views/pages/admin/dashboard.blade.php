<?php use Carbon\Carbon; ?>
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Weekly Statistics')
@section('header-scripts')

@endsection

@section('content')
    <div class="row">
        @foreach($dropzones as $d)
            @if($dropzones->count()%4==0)
                <div class="col-lg-3 col-xs-6">
            @else
                <div class="col-lg-4 col-xs-6">
            @endif
                <!-- small box -->
            @if($d->id==2)
                <div class="small-box bg-red">
            @elseif($d->id==3)
                <div class="small-box bg-yellow">
            @elseif($d->id==1)
                <div class="small-box bg-aqua">
            @endif
                    <div class="inner">
                        <h3>{{ $d->bookingsPax() }} PAX<small style="color: whitesmoke;"> / {{ $d->getThisWeekBookingCount() }} Bookings</small></h3>
                        <a href="{{ route('dz',['dropzone'=>$d->id]) }}" style="text-decoration: none; color: white">{{ title_case($d->name) }}</a>
                    </div>
                    <div class="icon">
                        <i class="ion ion-paper-airplane"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="row">
        <div class="col-xs-12 col-sm-6">
            <form role="form" action="{{ route('search.booking.code') }}" method="POST">
                {{ csrf_field() }}
                <div class="row">
                    <div class="col-xs-8">
                        <input type="text" class="form-control" name="code" placeholder="Search Booking by Code">
                    </div>
                    <div class="col-xs-4">
                        <button type="submit" class="btn btn-sm btn-flat btn-info">
                            <i class="fa fa-search"></i>&nbsp;Search
                        </button>
                    </div>
                </div>
            </form>
            <form role="form" action="{{ route('search.booking.name') }}" method="GET">
                {{ csrf_field() }}
                <div class="row">
                    <div class="col-xs-8">
                        <input type="text" class="form-control" name="name" placeholder="Search Booking by Name">
                    </div>
                    <div class="col-xs-4">
                        <button type="submit" class="btn btn-sm btn-flat btn-info">
                            <i class="fa fa-search"></i>&nbsp;Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('page-scripts')
@endsection