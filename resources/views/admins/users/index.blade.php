@extends('templates.app')

@section('title', 'Users | KSM Finance')

@section('content')
    <div class="admin-shell">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </div>
                <h1 class="section-title mb-0">User Accounts</h1>
            </div>
            <a class="btn btn-outline-dark rounded-pill px-4" href="{{ route('admin.dashboard') }}">Back to admin</a>
        </div>

        <div class="content-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="table-avatar">{{ collect(explode(' ', $user->name))->map(fn ($part) => $part[0] ?? '')->take(2)->implode('') }}</span>
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.users.impersonate', $user) }}">
                                        @csrf
                                        <button class="btn btn-primary btn-sm rounded-pill px-3" type="submit">
                                            Impersonate account
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">No standard user accounts found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
