
<aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

        <!-- Sidebar user panel (optional) -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ asset('bower_components/AdminLTE/dist/img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p>{{ $logged_user->first_name.' '.$logged_user->last_name }}</p>
                <!-- Status -->
                <a href="#"> {{ $logged_user->email }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <ul class="sidebar-menu">

            <li class="header">Main</li>
            <!-- Optionally, you can add icons to the links -->
            <li><a href="{{ route('agency.month') }}"><i class="fa fa-home"></i> <span>Home</span></a></li>

            <!--<li class="header">Reservations</li>
            <li><a href="/dashboard/bookings">Booking List</a></li>
             <li><a href="/dashboard/bookings/create">New Reservation</a></li> -->

            <li class="header">Bookings</li>
            <li><a href="{{ route('bookings.index.custom') }}">My Bookings</a></li>

        </ul>
        <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
</aside>