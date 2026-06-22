<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>

                <li>
                   <a href="{{ route('admin.dashboard') }}">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('pending.order') }}">
                        <i data-feather="shopping-cart"></i>
                        <span data-key="t-orders">Orders</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.all.product') }}">
                        <i data-feather="box"></i>
                        <span data-key="t-food">Food</span>
                    </a>
                </li>

                <li>
                    <a href="https://api.whatsapp.com/send?phone=263771255849" target="_blank">
                        <i data-feather="message-square"></i>
                        <span data-key="t-chats">Chats</span>
                    </a>
                </li>

                <!--<li>
                    <a href="#">
                        <i data-feather="map-pin"></i>
                        <span data-key="t-tracker">Tracker</span>
                    </a>
                </li>!-->

                <li>
                    <a href="{{ route('all.driver') }}">
                        <i data-feather="users"></i>
                        <span data-key="t-drivers">Drivers</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('approve.restaurant') }}">
                        <i data-feather="briefcase"></i>
                        <span data-key="t-restaurants">Restaurants</span>
                    </a>
                </li>
                
                 <li>
                    <a href="{{ route('all.areas') }}">
                        <i data-feather="users"></i>
                        <span data-key="t-drivers">Areas</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i data-feather="tag"></i>
                        <span data-key="t-sales">Sales</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i data-feather="credit-card"></i>
                        <span data-key="t-payments">Payments</span>
                    </a>
                </li>
                <li class="menu-title mt-2" data-key="t-components">Elements</li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="bar-chart-2"></i>
                        <span data-key="t-components">Manage Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('admin.all.reports') }}" data-key="t-alerts">All Reports</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="users"></i>
                        <span data-key="t-ui-elements">Role & Permission</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('all.permission') }}" data-key="t-lightbox">All Permission</a></li>
                        <li><a href="{{ route('all.roles') }}" data-key="t-range-slider">All Roles</a></li>
                        <li><a href="{{ route('add.roles.permission') }}" data-key="t-range-slider">Role In Permission</a></li>
                        <li><a href="{{ route('all.roles.permission') }}" data-key="t-range-slider">All Role In Permission</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="user-check"></i>
                        <span data-key="t-ui-elements">Manage Admin</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('all.admin') }}" data-key="t-lightbox">All Admin</a></li>
                        <li><a href="{{ route('add.admin') }}" data-key="t-range-slider">Add Admin</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        </div>
</div>