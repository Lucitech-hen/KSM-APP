<nav class="top-nav navbar navbar-expand-lg">
    <div class="container-fluid px-0">
        <a class="navbar-brand brand-tile" href="{{ route('dashboard') }}">
            <i class="bi bi-wallet2"></i>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav nav-pills-soft mx-lg-3 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-fill me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link" href="#">Revenue</a></li>
                <li class="nav-item"><a class="nav-link" href="#">History</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Messages</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Action</a></li>

                @if (auth()->user()?->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a>
                    </li>
                @endif
            </ul>

            <div class="ms-lg-auto d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <button class="icon-button" type="button" aria-label="Application menu"><i class="bi bi-grid-3x3-gap"></i></button>
                <button class="icon-button" type="button" aria-label="Notifications"><i class="bi bi-bell"></i></button>

                <div class="dropdown">
                    <button class="profile-chip dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="profile-avatar"><i class="bi bi-wallet2"></i></span>
                        <span class="text-start d-none d-sm-block">
                            <span class="profile-name">{{ auth()->user()->name }}</span>
                            <span class="profile-state">Online</span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        @if (auth()->user()?->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Manage users</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit">Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

@if (session('impersonator_id'))
    <div class="impersonation-ribbon">
        <div>
            <strong>Impersonation active.</strong>
            You are viewing this account as {{ auth()->user()->name }}.
        </div>
        <form method="POST" action="{{ route('impersonation.destroy') }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-dark btn-sm rounded-pill" type="submit">Return to admin</button>
        </form>
    </div>
@endif
