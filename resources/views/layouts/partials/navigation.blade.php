<style>
    .nav-sidebar .nav-link.active {
        background-color: rgba(255, 255, 255, 0.1) !important;
        /* light transparent white */
        color: #fff !important;
    }
</style>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('admin/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">TeamWork</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="position-relative">
                <img src="{{ asset('admin/dist/img/userlogo.png') }}" class="img-circle elevation-2"
                    style="width: 40px; height: 40px;" alt="User Image">
                @auth
                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle"
                        style="width: 10px; height: 10px;"></span>
                @endauth
            </div>

            {{-- Show username only when sidebar is expanded --}}
            <div class="info ms-2 d-none d-sm-inline">
                @auth
                    <a href="#" class="d-block text-white font-semibold">
                        {{ Auth::user()->name }} ({{ Auth::user()->roles->pluck('name')->join(', ') }})

                    </a>
                @else
                    <a href="{{ route('login') }}" class="d-block text-primary">
                        Login
                    </a>
                @endauth
            </div>
        </div>


        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                @can('view permissions')
                    <li class="nav-item">
                        <a href="{{ route('permissions.index') }}"
                            class="nav-link {{ request()->routeIs('permissions.index') ? 'active' : '' }}">

                            <i class="fas fa-user-shield me-2"></i>
                            <p>Permissions</p>
                        </a>
                    </li>
                @endcan
                @can('view roles')
                    <li class="nav-item">
                        <a href="{{ route('roles.index') }}"
                            class="nav-link {{ request()->routeIs('roles.index') ? 'active' : '' }}">

                            <i class="fab fa-critical-role me-4"></i>
                            <p>Roles</p>
                        </a>
                    </li>
                @endcan
                @can('view users')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                            class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">

                            <i class="fas fa-users me-2"></i>
                            <p>Users</p>
                        </a>
                    </li>
                @endcan
                <li class="nav-item">
                    <a href="{{ route('clients.index') }}" class="nav-link">
                        <i class="fa fa-user me-3.5" aria-hidden="true"></i>
                        <p>Clients</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
