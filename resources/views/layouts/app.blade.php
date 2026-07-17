<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Gym Membership</title>
    <link rel="stylesheet" href="{{ asset_cdn('fontawesome', 'vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset_cdn('bootstrap_css', 'vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand"><i class="fa-solid fa-dumbbell"></i><span>Gym Membership</span></div>
    <ul class="nav-list">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i><span>Dashboard</span>
            </a>
        </li>
        @can('manage-memberships')
            <li class="nav-item">
                <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-address-card"></i><span>Members</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('memberships.index') }}" class="nav-link {{ request()->routeIs('memberships.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-id-card"></i><span>Memberships</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-wave"></i><span>Payments</span>
                </a>
            </li>
        @endcan
        @can('manage-gym')
            <li class="nav-item">
                <a href="{{ route('plans.index') }}" class="nav-link {{ request()->routeIs('plans.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-tags"></i><span>Plans</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('classes.index') }}" class="nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-person-running"></i><span>Classes</span>
                </a>
            </li>
        @endcan
        @can('manage-attendance')
            <li class="nav-item">
                <a href="{{ route('attendance.index') }}" class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i><span>Attendance</span>
                </a>
            </li>
        @endcan
        @can('manage-users')
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-gear"></i><span>Users</span>
                </a>
            </li>
        @endcan
        @can('manage-users')
            <li class="nav-item">
                <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i><span>Activity</span>
                </a>
            </li>
        @endcan
    </ul>
</aside>
<div class="main-wrapper">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
            <h4 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h4>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-primary-subtle text-primary border px-3 py-2 rounded-pill">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-danger btn-sm rounded-pill" type="submit">Logout</button></form>
        </div>
    </header>
    <main class="content-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </main>
    <footer class="app-footer">
        <div><i class="fa-solid fa-dumbbell me-1"></i> Gym Membership Manager</div>
        <div class="text-muted">&copy; {{ date('Y') }} · Demo portfolio app</div>
    </footer>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">Delete <strong id="deleteItemName"></strong>?</div>
            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>
                <form id="deleteForm" method="POST">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset_cdn('bootstrap_js', 'vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', () => document.getElementById('sidebar').classList.toggle('active'));
const deleteModal = document.getElementById('deleteModal');
deleteModal?.addEventListener('show.bs.modal', e => {
    const b = e.relatedTarget;
    document.getElementById('deleteItemName').textContent = b.getAttribute('data-name');
    document.getElementById('deleteForm').action = b.getAttribute('data-url');
});
</script>
@yield('scripts')
</body>
</html>
