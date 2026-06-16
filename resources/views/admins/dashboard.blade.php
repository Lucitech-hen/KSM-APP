@extends('templates.app')

@section('title', 'Admin Dashboard | KSM Finance')

@section('content')
    <div class="admin-shell">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">
                    <i class="bi bi-shield-lock"></i>
                    <span>Admin</span>
                </div>
                <h1 class="section-title mb-0">Admin Dashboard</h1>
            </div>
            <a class="btn btn-primary rounded-pill px-4" href="{{ route('admin.users.index') }}">Manage users</a>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <span>Users</span>
                    <strong>{{ $userCount }}</strong>
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <span>Admins</span>
                    <strong>{{ $adminCount }}</strong>
                    <i class="bi bi-person-gear"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <span>Transactions</span>
                    <strong>{{ $totalTransactions }}</strong>
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Recent accounts</h2>
                <a class="small text-decoration-none" href="{{ route('admin.users.index') }}">View all</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge rounded-pill text-bg-light">{{ ucfirst($user->role) }}</span></td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
