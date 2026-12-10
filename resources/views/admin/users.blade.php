@extends('layouts.app')
@section('title', 'Users | BoardingFinder')
@section('content')
<main class="container admin-page">
    <div class="admin-heading">
        <div>
            <span class="section-kicker">Workspace</span>
            <h1>Users</h1>
            <p>Review accounts, approve owners, and disable accounts that break the rules. Listings and history are kept.</p>
        </div>
    </div>

    <section class="panel">
        <form class="admin-bar" method="GET" action="{{ route('admin.users.index') }}">
            <div><h2>All accounts</h2></div>
            <label class="sr-only" for="userSearch">Search</label>
            <input id="userSearch" class="admin-search" name="q" type="search" value="{{ request('q') }}" placeholder="Search name or email...">
            <select name="role" aria-label="Role">
                <option value="">All roles</option>
                @foreach(['renter' => 'Renters', 'owner' => 'Owners', 'admin' => 'Admins'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline" type="submit">Filter</button>
        </form>

        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Role</th><th>Owner status</th><th>Registered</th><th>Account</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $account)
                        <tr>
                            <td><strong>{{ $account->name }}</strong><small class="table-subtext">{{ $account->phone }}</small></td>
                            <td>{{ $account->email }}</td>
                            <td>{{ ucfirst($account->role) }}</td>
                            <td>
    @if($account->isOwner())
        <span class="application-status {{ $account->owner_status ?? 'pending' }}">{{ ucfirst($account->owner_status ?? 'pending') }}</span>
    @else
        —
    @endif
</td>
                            <td>{{ $account->created_at?->format('M d, Y') }}</td>
                            <td>
                                @if($account->isDisabled())
                                    <span class="application-status rejected">Disabled</span>
                                @else
                                    <span class="application-status approved">Active</span>
                                @endif
                            </td>
                            <td class="actions">
                                @if($account->isOwner() && $account->owner_status !== 'approved')
                                    <form class="inline" method="POST" action="{{ route('admin.owners.update', $account) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="btn btn-small" type="submit">Approve</button>
                                    </form>
                                @endif
                                @unless($account->isAdmin())
                                    <form class="inline" method="POST" action="{{ route('admin.users.toggle', $account) }}"
                                          onsubmit="return confirm('{{ $account->isDisabled() ? 'Enable this account again?' : 'Disable this account? The user will be logged out and cannot log in.' }}')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-small btn-outline" type="submit">{{ $account->isDisabled() ? 'Enable' : 'Disable' }}</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-empty">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $users->onEachSide(1)->links() }}</div>
    </section>
</main>
@endsection
