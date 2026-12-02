@extends('adminlte::page')

@section('title', 'Users')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">
@stop

@section('content_header')
<div class="users-header">
    <div>
        <span class="users-eyebrow">URBANWEAR / MANAGEMENT</span>
        <h1>Users</h1>
        <p>Manage customer accounts and user information.</p>
    </div>

    <div class="users-total">
        <span>Total Users</span>
        <strong>{{ $users->total() }}</strong>
    </div>
</div>
@stop

@section('content')

<div class="users-page">

    {{-- Filters --}}
    <div class="users-panel">

        <div class="panel-heading">
            <div>
                <h5>User Directory</h5>
                <p>Search and manage registered users</p>
            </div>

            <span class="users-count">
                {{ $users->total() }} Users
            </span>
        </div>

        <form method="GET"
              action="{{ route('admin.users.index') }}"
              class="users-filters">

            <div class="user-search">
                <label for="search">Search Users</label>

                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by name or email..."
                    >
                </div>
            </div>

            <div class="filter-field">
                <label for="role">Role</label>

                <select name="role" id="role">
                    <option value="">All Roles</option>
                    <option value="user"
                        @selected(request('role') === 'user')>
                        User
                    </option>
                    <option value="admin"
                        @selected(request('role') === 'admin')>
                        Admin
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="status">Status</label>

                <select name="status" id="status">
                    <option value="">All Statuses</option>
                    <option value="active"
                        @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="suspended"
                        @selected(request('status') === 'suspended')>
                        suspended
                    </option>
                </select>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn-users-filter">
                    <i class="fas fa-filter mr-1"></i>
                    Filter
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn-users-reset">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Users Table --}}
    <div class="users-panel users-table-panel">

        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>USER</th>
                        <th>EMAIL ADDRESS</th>
                        <th>ROLE</th>
                        <th>STATUS</th>
                        <th class="text-right">ACTION</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)

                        @php
                            $role = $user->role ?? 'user';
                            $status = $user->status ?? 'inactive';

                            $initial = mb_strtoupper(
                                mb_substr($user->name ?: '?', 0, 1)
                            );

                            $roleClass = $role === 'admin'
                                ? 'role-admin'
                                : 'role-user';

                            $statusClass = $status === 'active'
                                ? 'user-active'
                                : 'user-inactive';
                        @endphp

                        <tr>
                            {{-- User --}}
                            <td>
                                <div class="user-identity">
                                    <div class="user-avatar">
                                        {{ $initial }}
                                    </div>

                                    <div class="user-details">
                                        <strong>
                                            {{ $user->name ?: 'Unnamed User' }}
                                        </strong>

                                        <span>
                                            ID #{{ $user->id }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td>
                                <span class="user-email">
                                    {{ $user->email }}
                                </span>
                            </td>

                            {{-- Role --}}
                            <td>
                                <span class="role-badge {{ $roleClass }}">
                                    <span class="badge-dot"></span>
                                    {{ ucfirst($role) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    <span class="badge-dot"></span>
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            {{-- Action --}}
                            <td class="text-right">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="btn-user-edit"
                                   aria-label="Edit user {{ $user->id }}">
                                    <i class="fas fa-pen"></i>
                                    <span>Edit</span>
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="users-empty">
                                    <div class="empty-icon">
                                        <i class="fas fa-users"></i>
                                    </div>

                                    <h4>No users found</h4>

                                    <p>
                                        Try another search term or change
                                        your filters.
                                    </p>

                                    <a href="{{ route('admin.users.index') }}">
                                        Clear filters
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="users-pagination">
                <span>
                    Showing {{ $users->firstItem() ?? 0 }}
                    - {{ $users->lastItem() ?? 0 }}
                    of {{ $users->total() }} users
                </span>

                {{ $users->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>

</div>
@stop



