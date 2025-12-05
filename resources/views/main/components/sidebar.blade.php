<div id="sidebar" class='active'>
    <div class="sidebar-wrapper active shadow rounded">
        <div class="sidebar-header">
            <img src="{{ asset('landing/assets/img/logo.png') }}" alt="" srcset="">
        </div>

        <div class="sidebar-menu">
            <ul class="menu">

                <li class='sidebar-title'>Main Menu</li>
                @if (auth()->user()->hasRole('admin'))
                    <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class='sidebar-link'>
                            <i data-feather="home" width="20"></i>
                            <span>Dashboard</span>
                        </a>

                    </li>

                    <li class="sidebar-item  {{ request()->routeIs('admin.user.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.user.index') }}" class='sidebar-link'>
                            <i data-feather="users" width="20"></i>
                            <span>Users</span>
                        </a>

                    </li>
                    <li class="sidebar-item  {{ request()->routeIs('admin.plan.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.plan.index') }}" class='sidebar-link'>
                            <i data-feather="layers" width="20"></i>
                            <span>Plans</span>
                        </a>

                    </li>
                       <li class="sidebar-item {{ request()->routeIs('admin.message.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.message.index') }}" class='sidebar-link'>
                            <i data-feather="mail" width="20"></i>
                            <span>Messages</span>
                        </a>
                    </li>
                      <li class="sidebar-item {{ request()->routeIs('admin.announcement.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.announcement.index') }}" class='sidebar-link'>
                            <i data-feather="bell" width="20"></i>
                            <span>Announcements</span>
                        </a>
                    </li>
                @endif
                @if (auth()->user()->hasRole('user'))
                    <li class="sidebar-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('user.dashboard') }}" class='sidebar-link'>
                            <i data-feather="home" width="20"></i>
                            <span>Dashboard</span>
                        </a>

                    </li>
                    <li class="sidebar-item {{ request()->routeIs('user.resume.index') ? 'active' : '' }}">
                        <a href="{{ route('user.resume.index') }}" class='sidebar-link'>
                            <i data-feather="file-text" width="20"></i>
                            <span>Resume</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('user.project.index') ? 'active' : '' }}">
                        <a href="{{ route('user.project.index') }}" class='sidebar-link'>
                            <i data-feather="folder" width="20"></i>
                            <span>Projects</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('user.service.index') ? 'active' : '' }}">
                        <a href="{{ route('user.service.index') }}" class='sidebar-link'>
                            <i data-feather="briefcase" width="20"></i>
                            <span>Services</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('user.message.index') ? 'active' : '' }}">
                        <a href="{{ route('user.message.index') }}" class='sidebar-link'>
                            <i data-feather="mail" width="20"></i>
                            <span>Messages</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('dashboard.logout') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.logout') }}" class='sidebar-link text-danger'>
                            <i data-feather="log-out" width="20" class="text-danger"></i>
                            <span class="text-danger">Logout</span>
                        </a>
                    </li>
                    {{--  <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i data-feather="triangle" width="20"></i>
                            <span>Components</span>
                        </a>

                        <ul class="submenu ">

                            <li>
                                <a href="component-alert.html">Alert</a>
                            </li>

                        </ul>

                    </li>  --}}
                @endif
            </ul>
        </div>

        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>

</div>
