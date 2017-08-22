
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
            <li><a href="{{ route('admin.home') }}"><i class="fa fa-home"></i> <span>Home</span></a></li>
            <li><a href="{{ route('admin.month') }}"><i class="fa fa-calendar"></i> <span>Calendar</span></a></li>

            <!--<li class="header">Reservations</li>
            <li><a href="/dashboard/bookings">Booking List</a></li>
             <li><a href="/dashboard/bookings/create">New Reservation</a></li> -->

            <li class="header">Options</li>
            <li><a href="{{ route('admin.bookings.index.custom') }}">My Bookings</a></li>
            <li><a href="{{ route('admin.bookings.view.pending') }}">Sencond Jumps</a></li>
            <li><a href="{{ route('admin.payments.mercadopago') }}">Mercado Pago Payments</a></li>
            <li><a href="{{ route('admin.payments.openpay') }}">OpenPay Control</a></li>
             <li><a href="{{ route('check.diver.main') }}">Divers Balance</a></li>

            <li class="header">Administrator</li>
            <li class="treeview">
                <a href="#"><i class="fa fa-user"></i> <span>Configurations</span> <i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.dropzones.index') }}">Dropzones</a></li>
                    <li><a href="{{ route('admin.schedules.index') }}">Schedules</a></li>
                    <li><a href="{{ route('admin.exceptions.index') }}">Exceptions</a></li>
                    <li><a href="{{ route('admin.jumps.index') }}">Jumps</a></li>
                    <li><a href="{{ route('admin.multimedia.index') }}">Multimedia</a></li>
                    <li><a href="{{ route('admin.offers.index') }}">Offers</a></li>
                    <li><a href="{{ route('admin.promotions.index') }}">Promotions</a></li>
                    <li><a href="{{ route('admin.customers.index') }}">Customers</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#"><i class="fa fa-user"></i> <span>Users & Roles</span> <i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.users.index') }}">Users</a></li>
                    <li><a href="{{ route('admin.users.partner') }}">Partners</a></li>
                    <li><a href="{{ route('admin.users.partner.new') }}"><i class="fa fa-plus"></i> New Partner</a></li>
                    <li><a href="{{ route('admin.associate.new') }}"><i class="fa fa-plus"></i> New Associate</a></li>

                    <li><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                    <li><a href="{{ route('admin.logs.index') }}">Logs</a></li>
                </ul>
            </li>

        </ul>
        <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
</aside>
