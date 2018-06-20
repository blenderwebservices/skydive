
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
            <li>
                <a href="{{ route('admin.home') }}"><i class="fa fa-home"></i> <span>Home</span>
                </a>
            </li>
            <li><a href="{{ route('admin.month') }}"><i class="fa fa-calendar"></i> <span>Calendar</span></a></li>

            <!--<li class="header">Reservations</li>
            <li><a href="/dashboard/bookings">Booking List</a></li>
             <li><a href="/dashboard/bookings/create">New Reservation</a></li> -->

            <li class="header">Options</li>
            <li>
                <a href="{{ route('management.portal') }}">
                    <i class="fa fa-bar-chart"></i>
                    Seller Management
                </a>
            </li>
            <li>
                <a href="{{ route('management.jump.consolidation') }}">
                    <i class="fa fa-umbrella"></i>
                    Jump Consolidation
                </a>
            </li>

            <li>
                <a href="{{ route('admin.bookings.index.custom') }}">
                    <i class="fa fa-list"></i>
                    My Bookings
                </a>
            </li>
            <li>
                <a href="{{ route('admin.bookings.unconfirmed.date') }}">
                    <i class="fa fa-times"></i>
                    Unconfirmed
                </a>
            </li>
            <!--
            <li>
                <a href="{{ route('admin.payments.mercadopago') }}">
                    <i class="fa fa-list"></i>
                    Mercado Pago Payments
                </a>
            </li>
            -->
            <li>
                <a href="{{ route('admin.payments.openpay.date') }}">
                    <i class="fa fa-money"></i>
                    OpenPay Control
                </a>
            </li>

            <li>
                <a href="{{ route('check.diver.main') }}">
                    <i class="fa fa-certificate"></i>
                    Divers Balance
                </a>
            </li>
            <li>
                <a href="{{ route('admin.bookings.pending.date') }}">
                    <i class="fa fa-certificate"></i>
                    Sencond Jumps
                </a>
            </li>
            <li>
                <a href="{{ route('check.frequent.main') }}">
                    <i class="fa fa-certificate"></i>
                    Frequent Clients
                </a>
            </li>

            <li class="header">Administrator</li>
            <li class="treeview">
                <a href="#"><i class="fa fa-user"></i> <span>Configurations</span> <i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('admin.dropzones.index') }}">
                            <i class="fa fa-bar-list"></i>
                            Dropzones
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.schedules.index') }}">
                            <i class="fa fa-list"></i>
                            Schedules
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.exceptions.index') }}">
                            <i class="fa fa-list"></i>
                            Exceptions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.jumps.index') }}">
                            <i class="fa fa-list"></i>
                            Jumps
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.multimedia.index') }}">
                            <i class="fa fa-list"></i>
                            Multimedia
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.offers.index') }}">
                            <i class="fa fa-list"></i>
                            Offers
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.promotions.index') }}">
                            <i class="fa fa-list"></i>
                            Promotions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.customers.index') }}">
                            <i class="fa fa-list"></i>
                            Customers
                        </a>
                    </li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#"><i class="fa fa-user"></i> <span>Users & Roles</span> <i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('admin.users.index') }}">
                            <i class="fa fa-user"></i>
                            Users
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.partner') }}">
                            <i class="fa fa-list"></i>
                            Partners
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.partner.new') }}"><i class="fa fa-plus"></i> New Partner
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.associate.new') }}"><i class="fa fa-plus"></i> New Associate
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.roles.index') }}">
                            <i class="fa fa-list"></i>
                            Roles
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.logs.index') }}">
                            <i class="fa fa-asterisk"></i>
                            Logs
                        </a>
                    </li>
                </ul>
            </li>

        </ul>
        <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
</aside>
